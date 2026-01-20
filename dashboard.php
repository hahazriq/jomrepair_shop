<?php
session_start();
require 'conn/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Set active page for navbar highlighting
$activePage = 'dashboard';

// --- 1. HANDLE SALES FILTER (Month & Year) ---
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : 'all';
$selectedYear = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');

// --- 2. FETCH PHASE COUNTS ---
$sql = "SELECT phase, COUNT(*) AS total FROM jobs GROUP BY phase";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$counts = ['Submitted' => 0, 'Checking' => 0, 'Repairing' => 0, 'Completed' => 0];
foreach ($rows as $row) {
    if (isset($counts[$row['phase']]))
        $counts[$row['phase']] = (int) $row['total'];
}
$totalJobs = array_sum($counts);

// --- 3. FETCH TOP BRANDS & MODELS ---
$brandSql = "SELECT b.brand_name as phone_brand, COUNT(*) as total 
             FROM jobs j
             JOIN brands b ON j.brand_id = b.brand_id 
             GROUP BY b.brand_name 
             ORDER BY total DESC LIMIT 5";
$brandRows = $pdo->query($brandSql)->fetchAll(PDO::FETCH_ASSOC);

$modelSql = "SELECT dm.model_name as phone_model, b.brand_name as phone_brand, COUNT(*) as total 
             FROM jobs j
             JOIN brands b ON j.brand_id = b.brand_id
             JOIN device_models dm ON j.model_id = dm.model_id
             GROUP BY dm.model_name, b.brand_name 
             ORDER BY total DESC LIMIT 5";
$modelRows = $pdo->query($modelSql)->fetchAll(PDO::FETCH_ASSOC);

// --- 4. FETCH SALES REVENUE DATA ---
$revenueData = [];
$revenueLabels = [];

if ($selectedMonth === 'all') {
    $salesSql = "SELECT MONTHNAME(j.created_at) as label, SUM(p.amount) as total 
                 FROM jobs j
                 JOIN payments p ON j.job_id = p.job_id
                 WHERE YEAR(j.created_at) = :year AND j.phase = 'Completed'
                 GROUP BY MONTH(j.created_at) ORDER BY MONTH(j.created_at)";
    $salesStmt = $pdo->prepare($salesSql);
    $salesStmt->execute([':year' => $selectedYear]);
} else {
    $salesSql = "SELECT DAY(j.created_at) as label, SUM(p.amount) as total 
                 FROM jobs j
                 JOIN payments p ON j.job_id = p.job_id
                 WHERE MONTH(j.created_at) = :month AND YEAR(j.created_at) = :year AND j.phase = 'Completed'
                 GROUP BY DAY(j.created_at) ORDER BY DAY(j.created_at)";
    $salesStmt = $pdo->prepare($salesSql);
    $salesStmt->execute([':month' => $selectedMonth, ':year' => $selectedYear]);
}

while ($row = $salesStmt->fetch(PDO::FETCH_ASSOC)) {
    $revenueLabels[] = $row['label'];
    $revenueData[] = (float) $row['total'];
}
$totalRevenue = array_sum($revenueData);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | JomRepairShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F1F5F9;
            /* Light Slate background */
        }

        .card-dribbble {
            background: #FFFFFF;
            border-radius: 1.5rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="text-slate-800">

    <?php include 'navbaradmin.php'; ?>

    <div class="md:ml-64 pt-24 md:pt-10 px-6 pb-10">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Analytics <span
                        class="text-blue-600">Dashboard</span></h1>
                <p class="text-slate-500 font-medium">Monitoring data for
                    <?php echo $selectedMonth === 'all' ? 'Full Year' : date('F', mktime(0, 0, 0, $selectedMonth, 1)); ?>
                    <?php echo $selectedYear; ?>
                </p>
            </div>

            <form method="GET"
                class="flex items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
                <select name="year" onchange="this.form.submit()"
                    class="bg-transparent text-sm font-bold text-slate-700 px-3 focus:outline-none">
                    <?php
                    $currentYear = (int) date('Y');
                    for ($y = $currentYear; $y >= $currentYear - 5; $y--) {
                        echo "<option value='$y' " . ($selectedYear == $y ? 'selected' : '') . ">$y</option>";
                    }
                    ?>
                </select>
                <div class="h-6 w-px bg-slate-200"></div>
                <select name="month" onchange="this.form.submit()"
                    class="bg-transparent text-sm font-bold text-blue-600 px-3 focus:outline-none">
                    <option value="all" <?php echo $selectedMonth === 'all' ? 'selected' : ''; ?>>All Months</option>
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $mName = date('F', mktime(0, 0, 0, $m, 1));
                        echo "<option value='$m' " . ($selectedMonth == $m ? 'selected' : '') . ">$mName</option>";
                    }
                    ?>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="card-dribbble p-6 border-t-4 border-blue-500">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Revenue</p>
                <p class="mt-2 text-2xl font-black text-slate-900">RM <?php echo number_format($totalRevenue, 2); ?></p>
            </div>
            <div class="card-dribbble p-6 border-t-4 border-indigo-500">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Top Brand</p>
                <p class="mt-2 text-2xl font-black text-slate-900"><?php echo $brandRows[0]['phone_brand'] ?? 'N/A'; ?>
                </p>
            </div>
            <div class="card-dribbble p-6 border-t-4 border-slate-900">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Jobs</p>
                <p class="mt-2 text-2xl font-black text-slate-900"><?php echo $totalJobs; ?></p>
            </div>
            <div class="card-dribbble p-6 border-t-4 border-emerald-500">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Completed</p>
                <p class="mt-2 text-2xl font-black text-slate-900"><?php echo $counts['Completed']; ?></p>
            </div>
        </div>

        <div class="card-dribbble p-8 mb-10">
            <h3 class="text-slate-900 font-bold mb-6 flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-600 rounded-full"></span>
                Revenue Performance Trend
            </h3>
            <div class="relative h-[350px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="card-dribbble p-8">
                <h3 class="text-slate-900 font-bold mb-6">Repair Volume by Brand</h3>
                <div class="relative h-[300px]">
                    <canvas id="brandChart"></canvas>
                </div>
            </div>

            <div class="card-dribbble p-8">
                <h3 class="text-slate-900 font-bold mb-6">Top Models Leaderboard</h3>
                <div class="space-y-6">
                    <?php if (empty($modelRows)): ?>
                        <p class="text-slate-400 italic">No model data available.</p>
                    <?php endif; ?>
                    <?php foreach ($modelRows as $index => $m):
                        $pct = $totalJobs > 0 ? ($m['total'] / $totalJobs) * 100 : 0;
                        ?>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-bold text-slate-700">
                                    <span class="text-blue-600 mr-2">#<?php echo $index + 1; ?></span>
                                    <?php echo htmlspecialchars($m['phone_brand'] . ' ' . $m['phone_model']); ?>
                                </span>
                                <span class="text-slate-500 font-semibold"><?php echo $m['total']; ?> Jobs</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full" style="width: <?php echo $pct; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        const revCtx = document.getElementById('revenueChart').getContext('2d');
        const revGradient = revCtx.createLinearGradient(0, 0, 0, 400);
        revGradient.addColorStop(0, 'rgba(37, 99, 235, 0.1)');
        revGradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($revenueLabels); ?>,
                datasets: [{
                    label: 'Revenue (RM)',
                    data: <?php echo json_encode($revenueData); ?>,
                    borderColor: '#2563eb',
                    backgroundColor: revGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f1f5f9' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#64748b' } }
                }
            }
        });

        new Chart(document.getElementById('brandChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($brandRows, 'phone_brand')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($brandRows, 'total')); ?>,
                    backgroundColor: '#3b82f6',
                    borderRadius: 10,
                    barThickness: 20
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
                    y: { grid: { display: false }, ticks: { color: '#1e293b', font: { weight: 'bold' } } }
                }
            }
        });
    </script>
</body>

</html>