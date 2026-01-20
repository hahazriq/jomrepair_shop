<?php
session_start();
require 'conn/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$jobId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($jobId <= 0) {
    header('Location: admin_jobs_list.php');
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phase = $_POST['phase'] ?? 'Submitted';
    $checker_id = $_POST['checker_id'] !== '' ? (int) $_POST['checker_id'] : null;
    $repairer_id = $_POST['repairer_id'] !== '' ? (int) $_POST['repairer_id'] : null;
    $agreed_price = $_POST['agreed_price'] !== '' ? (float) $_POST['agreed_price'] : 0;
    $status_notes = $_POST['status'] ?? '';

    try {
        $pdo->beginTransaction();

        $sql = "UPDATE jobs
                SET phase = :phase,
                    assigned_checker = :checker_id,
                    assigned_repairer = :repairer_id
                WHERE job_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':phase' => $phase,
            ':checker_id' => $checker_id,
            ':repairer_id' => $repairer_id,
            ':id' => $jobId,
        ]);

        $payUpd = $pdo->prepare("UPDATE payments SET amount = ? WHERE job_id = ?");
        $payUpd->execute([$agreed_price, $jobId]);
        if ($payUpd->rowCount() == 0) {
            $chk = $pdo->prepare("SELECT payment_id FROM payments WHERE job_id = ?");
            $chk->execute([$jobId]);
            if (!$chk->fetch()) {
                $insPay = $pdo->prepare("INSERT INTO payments (job_id, amount, payment_status, payment_method) VALUES (?, ?, 'Pending', 'Cash')");
                $insPay->execute([$jobId, $agreed_price]);
            }
        }

        if ($status_notes !== '') {
            $histSql = "INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, ?, ?, ?)";
            $stmtHist = $pdo->prepare($histSql);
            $stmtHist->execute([$jobId, ucfirst($phase), $status_notes, $_SESSION['user_id']]);
        }

        if ($status_notes === '' && isset($_POST['phase'])) {
            $histSql = "INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, ?, ?, ?)";
            $stmtHist = $pdo->prepare($histSql);
            $stmtHist->execute([$jobId, ucfirst($phase), "Job updated by admin", $_SESSION['user_id']]);
        }

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
    }

    header('Location: admin_jobs_list.php');
    exit;
}

$sql = "SELECT 
            j.*, 
            dm.model_name as model,
            co.color_name as phone_color,
            b.brand_name as brand, 
            uc.name as customer_name, 
            uc.email as customer_email, 
            cp.phone as customer_phone,
            p.amount as agreed_price, p.payment_status 
        FROM jobs j
        LEFT JOIN brands b ON j.brand_id = b.brand_id
        LEFT JOIN device_models dm ON j.model_id = dm.model_id
        LEFT JOIN colors co ON j.color_id = co.color_id
        LEFT JOIN users uc ON j.customer_id = uc.user_id
        LEFT JOIN customer_profiles cp ON uc.user_id = cp.user_id
        LEFT JOIN payments p ON j.job_id = p.job_id
        WHERE j.job_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $jobId]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    header('Location: admin_jobs_list.php');
    exit;
}

$staffStmt = $pdo->query("SELECT user_id as id, name, role FROM users WHERE role IN ('checker','repairer') ORDER BY role, name");
$staffRows = $staffStmt->fetchAll(PDO::FETCH_ASSOC);

$histStmt = $pdo->prepare("SELECT * FROM job_status_history WHERE job_id = ? ORDER BY changed_at DESC");
$histStmt->execute([$jobId]);
$history = $histStmt->fetchAll(PDO::FETCH_ASSOC);

$imgStmt = $pdo->prepare("SELECT * FROM job_images WHERE job_id = ? ORDER BY uploaded_at DESC");
$imgStmt->execute([$jobId]);
$jobImages = $imgStmt->fetchAll(PDO::FETCH_ASSOC);

$checkerDiagnosis = '';
foreach ($history as $h) {
    if (stripos($h['note'], 'Diagnosis:') !== false || $h['status'] === 'Checking') {
        $checkerDiagnosis = $h['note'];
        break;
    }
}

$customerAgreedInHistory = false;
foreach ($history as $h) {
    if (stripos($h['note'], 'Customer AGREED') !== false) {
        $customerAgreedInHistory = true;
        break;
    }
}

$derivedConsent = 'Pending';
$p = $job['phase'];
if ($customerAgreedInHistory || in_array($p, ['Repairing', 'Pickup', 'Completed'])) {
    $derivedConsent = 'Agreed';
} elseif ($p === 'Cancelled') {
    $derivedConsent = 'Cancelled';
}

$repairerCompletedLog = false;
foreach ($history as $h) {
    if (stripos($h['note'], 'Repair completed') !== false) {
        $repairerCompletedLog = true;
        break;
    }
}

$checkerDone = in_array($p, ['Pending', 'Repairing', 'Pickup', 'Completed', 'Cancelled']);
if (!$checkerDone) {
    // Check history for latest status
    foreach ($history as $h) {
        if (stripos($h['note'], 'Inspection completed') !== false) {
            $checkerDone = true;
            break;
            1; // Found latest relevant action
        }
        if (stripos($h['note'], 'Status reverted') !== false && stripos($h['note'], 'Checker') !== false) {
            $checkerDone = false;
            break;
            1; // Found latest relevant action
        }
    }
}

$repairerDone = in_array($p, ['Pickup', 'Completed']);
if (!$repairerDone) {
    // Check history for latest status
    foreach ($history as $h) {
        if (stripos($h['note'], 'Repair completed') !== false) {
            $repairerDone = true;
            break;
            1;
        }
        if (stripos($h['note'], 'Status reverted') !== false && stripos($h['note'], 'Repairer') !== false) {
            $repairerDone = false;
            break;
            1;
        }
    }
}

$checkerDoneText = $checkerDone ? 'Completed' : 'Pending';
$repairerDoneText = $repairerDone ? 'Completed' : 'Pending';

$paymentText = 'Pending';
if (!empty($job['payment_status'])) {
    $paymentText = ucfirst($job['payment_status'] ?? '');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job #<?php echo htmlspecialchars($job['job_id']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #f5f9ff 50%, #ffffff 100%);
        }

        .card-white {
            background: white;
            border: 1px solid #e3f2fd;
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.08);
        }

        .card-white:hover {
            box-shadow: 0 4px 16px rgba(25, 118, 210, 0.12);
        }
    </style>
</head>

<body class="min-h-screen pb-20">
    <?php include 'navbaradmin.php'; ?>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-28">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="flex text-sm text-blue-600 mb-2" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li><a href="admin_jobs_list.php" class="hover:text-blue-800 font-medium">Jobs</a></li>
                        <li><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" />
                            </svg></li>
                        <li class="text-blue-900 font-semibold">Edit Job</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-blue-900 tracking-tight">Job Order
                    #<?php echo htmlspecialchars($job['job_id']); ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <span
                    class="px-4 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-sm font-semibold">
                    <?php echo htmlspecialchars($job['phase']); ?>
                </span>
            </div>
        </div>

        <form method="post" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-6">
                    <div class="card-white rounded-3xl overflow-hidden transition-shadow">
                        <div class="p-6 border-b border-blue-100 bg-gradient-to-r from-blue-50 to-white">
                            <h2 class="text-lg font-semibold text-blue-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Request Information
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <label
                                        class="block text-xs font-bold uppercase tracking-widest text-blue-600 mb-3">Customer
                                        Details</label>
                                    <div class="space-y-1">
                                        <p class="text-gray-900 font-semibold text-lg">
                                            <?php echo htmlspecialchars($job['customer_name']); ?>
                                        </p>
                                        <p class="text-gray-600 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <?php echo htmlspecialchars($job['customer_phone']); ?>
                                        </p>
                                        <p class="text-gray-600 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <?php echo htmlspecialchars($job['customer_email']); ?>
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold uppercase tracking-widest text-blue-600 mb-3">Device
                                        Details</label>
                                    <div class="inline-flex flex-wrap gap-2">
                                        <span
                                            class="bg-blue-50 text-blue-800 px-3 py-1 rounded-lg border border-blue-200 text-sm font-medium"><?php echo htmlspecialchars($job['brand']); ?></span>
                                        <span
                                            class="bg-blue-600 text-white px-3 py-1 rounded-lg border border-blue-700 text-sm font-semibold"><?php echo htmlspecialchars($job['model']); ?></span>
                                        <span
                                            class="bg-gray-100 text-gray-700 px-3 py-1 rounded-lg border border-gray-300 text-sm"><?php echo htmlspecialchars($job['phone_color'] ?? 'N/A'); ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8">
                                <label
                                    class="block text-xs font-bold uppercase tracking-widest text-blue-600 mb-3">Problem
                                    Description</label>
                                <div
                                    class="bg-blue-50 rounded-2xl p-5 border border-blue-100 text-gray-700 leading-relaxed italic">
                                    "<?php echo nl2br(htmlspecialchars($job['problem_description'] ?? '')); ?>"
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($jobImages)): ?>
                        <div class="card-white rounded-3xl p-6 transition-shadow">
                            <h3 class="text-sm font-bold uppercase tracking-widest text-blue-600 mb-4">Attached Evidence
                            </h3>
                            <div class="flex gap-4 overflow-x-auto pb-2">
                                <?php foreach ($jobImages as $img): ?>
                                    <a href="<?php echo htmlspecialchars($img['image_path']); ?>" target="_blank"
                                        class="flex-shrink-0">
                                        <img src="<?php echo htmlspecialchars($img['image_path']); ?>"
                                            class="w-32 h-32 rounded-2xl object-cover border-2 border-blue-200 hover:border-blue-500 transition-all shadow-md hover:scale-105">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="card-white rounded-3xl p-6 space-y-4 transition-shadow">
                        <label for="status" class="block text-sm font-semibold text-blue-900">Update Job Progress /
                            Diagnosis</label>
                        <textarea id="status" name="status" rows="4"
                            class="w-full bg-white border-2 border-blue-200 rounded-2xl p-4 text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            placeholder="Type internal notes or diagnostic results here..."></textarea>

                        <?php if (!empty($checkerDiagnosis)): ?>
                            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200">
                                <div class="flex items-center gap-2 mb-2 text-blue-700 text-xs font-bold uppercase">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    Latest Checker Log
                                </div>
                                <p class="text-sm text-gray-700 italic"><?php echo htmlspecialchars($checkerDiagnosis); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="card-white rounded-3xl p-6 space-y-6 transition-shadow">
                        <h3
                            class="text-sm font-bold uppercase tracking-widest text-blue-600 border-b border-blue-100 pb-4">
                            Job Controls</h3>

                        <div>
                            <label class="block text-xs text-gray-600 mb-2 font-semibold">Workflow Phase</label>
                            <select name="phase"
                                class="w-full bg-white border-2 border-blue-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                                <?php
                                $phases = ['Submitted', 'Checking', 'Pending', 'Repairing', 'Pickup', 'Completed', 'Cancelled'];
                                foreach ($phases as $p):
                                    ?>
                                    <option value="<?php echo $p; ?>" <?php echo ($job['phase'] === $p) ? 'selected' : ''; ?>>
                                        <?php echo $p; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs text-gray-600 mb-2 font-semibold">Agreed Price</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-blue-600 font-bold">RM</span>
                                <input type="number" step="0.01" name="agreed_price"
                                    value="<?php echo htmlspecialchars($job['agreed_price'] ?? 0); ?>"
                                    class="w-full bg-white border-2 border-blue-200 rounded-xl pl-12 pr-4 py-3 text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-mono transition-all">
                            </div>
                        </div>

                        <div class="pt-4 space-y-3">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600 font-medium">Payment:</span>
                                <span
                                    class="font-bold <?php echo strtolower($paymentText) === 'paid' ? 'text-emerald-600' : 'text-amber-600'; ?>">
                                    <?php echo $paymentText; ?>
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600 font-medium">Consent:</span>
                                <span
                                    class="font-bold <?php echo $derivedConsent === 'Agreed' ? 'text-emerald-600' : 'text-gray-800'; ?>">
                                    <?php echo $derivedConsent; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-white rounded-3xl p-6 space-y-6 transition-shadow">
                        <h3
                            class="text-sm font-bold uppercase tracking-widest text-blue-600 border-b border-blue-100 pb-4">
                            Staff Assignment</h3>

                        <div>
                            <label class="block text-xs text-gray-600 mb-2 font-semibold">
                                Checker Staff
                                <?php if ($checkerDone): ?>
                                    <span
                                        class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase tracking-wide">Completed</span>
                                <?php else: ?>
                                    <span
                                        class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 uppercase tracking-wide">Pending</span>
                                <?php endif; ?>
                            </label>
                            <select name="checker_id"
                                class="w-full bg-white border-2 border-blue-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all">
                                <option value="">— Unassigned —</option>
                                <?php foreach ($staffRows as $s):
                                    if ($s['role'] !== 'checker')
                                        continue; ?>
                                    <option value="<?php echo $s['id']; ?>" <?php echo ($job['assigned_checker'] == $s['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs text-gray-600 mb-2 font-semibold">
                                Repairer Staff
                                <?php if ($repairerDone): ?>
                                    <span
                                        class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase tracking-wide">Completed</span>
                                <?php else: ?>
                                    <span
                                        class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 uppercase tracking-wide">Pending</span>
                                <?php endif; ?>
                            </label>
                            <select name="repairer_id"
                                class="w-full bg-white border-2 border-blue-200 rounded-xl px-4 py-3 text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all">
                                <option value="">— Unassigned —</option>
                                <?php foreach ($staffRows as $s):
                                    if ($s['role'] !== 'repairer')
                                        continue; ?>
                                    <option value="<?php echo $s['id']; ?>" <?php echo ($job['assigned_repairer'] == $s['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl transition-all shadow-lg shadow-blue-600/30 hover:shadow-blue-600/40 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Update Job Record
                    </button>

                    <a href="admin_jobs_list.php"
                        class="block text-center text-sm text-gray-600 hover:text-blue-700 transition-colors font-medium">
                        Discard changes and return
                    </a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>