<?php
session_start();
require 'conn/config.php';

// Only repairer allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'repairer') {
    header('Location: index.php');
    exit;
}

$repairerDbId = $_SESSION['user_id'];

// Handle repair completion
// Handle repair completion / revert
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id']) && isset($_POST['status'])) {
    $jobId = (int) $_POST['job_id'];
    $status = $_POST['status']; // 'completed' or 'pending'

    // Get current latest status
    $stmt = $pdo->prepare("SELECT note FROM job_status_history WHERE job_id = ? ORDER BY changed_at DESC");
    $stmt->execute([$jobId]);
    $history = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $isCompleted = false;
    foreach ($history as $note) {
        if (stripos($note, 'Repair completed') !== false) {
            $isCompleted = true;
            break;
            1;
        }
        if (stripos($note, 'Status reverted') !== false) {
            $isCompleted = false;
            break;
            1;
        }
    }

    if ($status === 'completed' && !$isCompleted) {
        // Mark as Done
        $hist = $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Repairing', 'Repair completed. Device pending QA/Pickup.', ?)");
        $hist->execute([$jobId, $repairerDbId]);
    } elseif ($status === 'pending' && $isCompleted) {
        // Revert to In Progress
        $hist = $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Repairing', 'Status reverted to In Progress by Repairer.', ?)");
        $hist->execute([$jobId, $repairerDbId]);
    }

    header('Location: repairer_dashboard.php');
    exit;
}

// Jobs assigned to this repairer and in repairing phase
$sql = "SELECT 
            j.*, 
            dm.model_name as model,
            b.brand_name as brand, 
            uc.name as customer_name, 
            cp.phone as customer_phone
        FROM jobs j 
        JOIN brands b ON j.brand_id = b.brand_id
        JOIN device_models dm ON j.model_id = dm.model_id
        JOIN users uc ON j.customer_id = uc.user_id
        JOIN customer_profiles cp ON uc.user_id = cp.user_id
        WHERE j.assigned_repairer = :repairer_id AND j.phase = 'Repairing'
        ORDER BY j.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['repairer_id' => $repairerDbId]);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Queue | JomRepair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-900 min-h-screen">

    <?php include 'navbarrepairer.php'; ?>

    <main class="max-w-[1440px] mx-auto px-6 lg:px-12 py-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span
                        class="px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] font-bold uppercase tracking-wider rounded">Technical
                        Ops</span>
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Repair Queue</h1>
                <p class="text-slate-500 mt-1 text-sm font-medium">Handle your active hardware assignments.</p>
            </div>

            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
                <div class="px-4 py-2 border-r border-slate-100 text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Active Tasks</p>
                    <p class="text-xl font-black text-indigo-600"><?php echo count($jobs); ?></p>
                </div>
                <div class="px-4 py-2 text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</p>
                    <p class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Online
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th
                                class="px-8 py-5 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                Hardware Info</th>
                            <th
                                class="px-8 py-5 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                Customer Contact</th>
                            <th
                                class="px-8 py-5 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                Diagnosis Note</th>
                            <th
                                class="px-8 py-5 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if (!$jobs): ?>
                            <tr>
                                <td colspan="4" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>
                                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No active
                                            repair tickets</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jobs as $job): ?>
                                <?php
                                // Fetch completion status for this job
                                $stmtH = $pdo->prepare("SELECT note FROM job_status_history WHERE job_id = ? ORDER BY changed_at DESC");
                                $stmtH->execute([$job['job_id']]);
                                $jHistory = $stmtH->fetchAll(PDO::FETCH_COLUMN);

                                $isRepairDone = false;
                                foreach ($jHistory as $note) {
                                    if (stripos($note, 'Repair completed') !== false) {
                                        $isRepairDone = true;
                                        break; 1;
                                    }
                                    if (stripos($note, 'Status reverted') !== false) {
                                        $isRepairDone = false;
                                        break; 1;
                                    }
                                }
                                ?>
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    <td class="px-8 py-6">
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 font-mono text-[10px] font-bold mb-2 uppercase">#JOB-<?php echo $job['job_id']; ?></span>
                                        <h3 class="text-base font-bold text-slate-900 leading-tight"><?php echo htmlspecialchars($job['model']); ?></h3>
                                        <p class="text-xs font-bold text-indigo-500 uppercase tracking-wider mt-1"><?php echo htmlspecialchars($job['brand']); ?></p>
                                    </td>

                                    <td class="px-8 py-6">
                                        <p class="text-sm font-bold text-slate-700"><?php echo htmlspecialchars($job['customer_name']); ?></p>
                                        <div class="flex items-center gap-1.5 mt-1 text-slate-400">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2"/></svg>
                                            <span class="text-xs font-medium"><?php echo htmlspecialchars($job['customer_phone']); ?></span>
                                        </div>
                                    </td>

                                    <td class="px-8 py-6 max-w-xs">
                                        <div class="bg-slate-50 rounded-xl p-3 border border-slate-100 group-hover:bg-white group-hover:border-indigo-100 transition-all">
                                            <p class="text-xs text-slate-600 leading-relaxed font-medium italic italic">
                                                "<?php echo htmlspecialchars($job['problem_description']); ?>"
                                            </p>
                                        </div>
                                        <p class="mt-2 text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Assigned: <?php echo date('d M Y', strtotime($job['created_at'])); ?></p>
                                    </td>

                                    <td class="px-8 py-6 text-right">
                                        <form method="post" onchange="this.submit()">
                                            <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                            <div class="relative inline-block w-40">
                                                <select name="status" 
                                                    class="block w-full rounded-xl border-0 py-2.5 pl-4 pr-10 text-xs font-bold leading-5 focus:ring-2 sm:text-sm sm:leading-6 cursor-pointer shadow-sm transition-all
                                                    <?php echo $isRepairDone 
                                                        ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 focus:ring-emerald-500' 
                                                        : 'bg-white text-slate-600 ring-1 ring-slate-200 focus:ring-indigo-500'; ?>">
                                                    <option value="pending" <?php echo !$isRepairDone ? 'selected' : ''; ?>>In Progress</option>
                                                    <option value="completed" <?php echo $isRepairDone ? 'selected' : ''; ?>>✓ Completed</option>
                                                </select>
                                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                                    <?php if ($isRepairDone): ?>
                                                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                                    <?php else: ?>
                                                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                        </svg>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>

</html>