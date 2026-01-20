<?php
session_start();
require 'conn/config.php';

// Only checker allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'checker') {
    header('Location: index.php');
    exit;
}

$checkerDbId = $_SESSION['user_id'];

// Handle inspection completion
// Handle inspection completion / revert / save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'])) {
    $jobId = (int) $_POST['job_id'];
    $diagnosis = trim($_POST['checker_diagnosis'] ?? '');
    $status = $_POST['status'] ?? 'pending';

    // Get current latest status
    $stmt = $pdo->prepare("SELECT note FROM job_status_history WHERE job_id = ? ORDER BY changed_at DESC");
    $stmt->execute([$jobId]);
    $history = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $isCompleted = false;
    foreach ($history as $hNote) {
        if (stripos($hNote, 'Inspection completed') !== false) {
            $isCompleted = true;
            break;
            1;
        }
        if (stripos($hNote, 'Status reverted') !== false) {
            $isCompleted = false;
            break;
            1;
        }
    }

    if ($status === 'completed' && !$isCompleted) {
        // Mark as Done
        $note = "Inspection completed. Diagnosis: " . ($diagnosis ?: 'No notes');
        $hist = $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Checking', ?, ?)");
        $hist->execute([$jobId, $note, $checkerDbId]);
    } elseif ($status === 'pending' && $isCompleted) {
        // Revert
        $hist = $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Checking', 'Status reverted to In Progress by Checker.', ?)");
        $hist->execute([$jobId, $checkerDbId]);
    } else {
        // Just saving notes (optional feature, or implicit when staying in 'pending')
        // For now, we only log if they explicitly complete or revert. 
        // If they just edit text and stay pending, we might want to update the latest log or add a generic 'Update' log.
        // Let's add a "Diagnostic update" log if text is present and status is pending.
        if ($diagnosis && $status === 'pending') {
            $hist = $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Checking', ?, ?)");
            $hist->execute([$jobId, "Diagnostic update: $diagnosis", $checkerDbId]);
        }
    }

    header('Location: checker_dashboard.php');
    exit;
}

// Jobs assigned to this checker and still in checking phase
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
        WHERE j.assigned_checker = :checker_id AND j.phase = 'Checking'
        ORDER BY j.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['checker_id' => $checkerDbId]);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspector Portal | JomRepairShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            /* Slate 100 */
        }

        .checker-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        /* Unique gradient for the checker header */
        .checker-header {
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            border-bottom: 2px solid #bae6fd;
        }
    </style>
</head>

<body class="text-slate-800 min-h-screen">

    <?php include 'navbarchecker.php'; ?>

    <div class="container mx-auto px-6 py-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                    <span class="text-sky-600 font-bold uppercase tracking-widest text-[10px]">Quality Assurance
                        Portal</span>
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Checking Queue</h1>
                <p class="text-slate-500 text-sm mt-1">Please verify device hardware and log diagnostic notes below.</p>
            </div>

            <div class="bg-white border border-sky-100 rounded-2xl px-6 py-4 shadow-sm flex items-center gap-4">
                <div class="bg-sky-50 p-3 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-sky-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Active Load</span>
                    <span class="text-2xl font-black text-slate-800"><?php echo count($jobs); ?> <span
                            class="text-sm font-medium text-slate-500 uppercase">Jobs</span></span>
                </div>
            </div>
        </div>

        <div class="checker-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm border-separate border-spacing-0">
                    <thead class="checker-header text-slate-500">
                        <tr>
                            <th class="px-8 py-5 font-bold uppercase tracking-wider text-[11px]">Job Ref</th>
                            <th class="px-8 py-5 font-bold uppercase tracking-wider text-[11px]">Customer</th>
                            <th class="px-8 py-5 font-bold uppercase tracking-wider text-[11px]">Device Info</th>
                            <th class="px-8 py-5 font-bold uppercase tracking-wider text-[11px]">Reported Issue</th>
                            <th class="px-8 py-5 font-bold uppercase tracking-wider text-[11px] text-center">Diagnostic
                                Input</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (!$jobs): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="bg-slate-50 p-6 rounded-full mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-300"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <p class="text-slate-400 font-medium text-lg">Queue is empty. Great job!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jobs as $job): ?>
                                <?php
                                // Fetch completion status
                                $stmtH = $pdo->prepare("SELECT note FROM job_status_history WHERE job_id = ? ORDER BY changed_at DESC");
                                $stmtH->execute([$job['job_id']]);
                                $jHistory = $stmtH->fetchAll(PDO::FETCH_COLUMN);

                                $isInspectionDone = false;
                                $lastDiagnosis = '';
                                foreach ($jHistory as $note) {
                                    if (stripos($note, 'Inspection completed') !== false) {
                                        $isInspectionDone = true;
                                        // Try to extract diagnosis if needed, but we usually just want the status
                                        break; 1;
                                    }
                                    if (stripos($note, 'Status reverted') !== false) {
                                        $isInspectionDone = false;
                                        break; 1;
                                    }
                                }
                                ?>
                                <tr class="hover:bg-sky-50/30 transition-colors group">
                                    <td class="px-8 py-6 align-top">
                                        <span class="font-mono font-bold text-sky-700 bg-sky-100 px-3 py-1.5 rounded-lg text-xs">
                                            #<?php echo htmlspecialchars($job['job_id']); ?>
                                        </span>
                                    </td>

                                    <td class="px-8 py-6 align-top">
                                        <div class="font-bold text-slate-900"><?php echo htmlspecialchars($job['customer_name']); ?></div>
                                        <div class="text-sky-600 text-xs mt-1 font-medium">
                                            <?php echo htmlspecialchars($job['customer_phone']); ?>
                                        </div>
                                    </td>

                                    <td class="px-8 py-6 align-top">
                                        <div class="text-slate-800 font-bold"><?php echo htmlspecialchars($job['model']); ?></div>
                                        <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-0.5">
                                            <?php echo htmlspecialchars($job['brand']); ?>
                                        </div>
                                    </td>

                                    <td class="px-8 py-6 align-top">
                                        <div class="bg-slate-50 border border-slate-100 p-3 rounded-xl">
                                            <p class="text-slate-600 italic text-xs leading-relaxed">
                                                "<?php echo htmlspecialchars($job['problem_description']); ?>"
                                            </p>
                                        </div>
                                        <div class="text-[10px] text-slate-400 mt-3 font-medium flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Logged: <?php echo date('M d, H:i', strtotime($job['created_at'])); ?>
                                        </div>
                                    </td>

                                    <td class="px-8 py-6 align-top text-center w-80">
                                        <form method="post" class="flex flex-col gap-3">
                                            <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($job['job_id']); ?>">

                                            <textarea name="checker_diagnosis"
                                                class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl p-3 focus:border-sky-400 focus:ring-4 focus:ring-sky-50 outline-none transition-all resize-none shadow-inner"
                                                placeholder="Write technical findings..." rows="3"></textarea>

                                            <div class="flex gap-2">
                                                <div class="relative flex-1">
                                                     <select name="status" 
                                                        class="block w-full rounded-xl border-0 py-3 pl-3 pr-8 text-[11px] font-bold uppercase tracking-wide cursor-pointer shadow-sm transition-all appearance-none
                                                        <?php echo $isInspectionDone 
                                                            ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 focus:ring-emerald-500' 
                                                            : 'bg-white text-slate-600 ring-1 ring-slate-200 focus:ring-sky-500'; ?>">
                                                        <option value="pending" <?php echo !$isInspectionDone ? 'selected' : ''; ?>>In Progress</option>
                                                        <option value="completed" <?php echo $isInspectionDone ? 'selected' : ''; ?>>Completed</option>
                                                    </select>
                                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                        <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                        </svg>
                                                    </div>
                                                </div>

                                                <button type="submit"
                                                    class="bg-slate-900 hover:bg-sky-600 text-white text-[10px] font-bold uppercase tracking-widest px-4 rounded-xl transition-all active:scale-95 shadow-lg shadow-slate-200 hover:shadow-sky-100 flex items-center justify-center gap-2">
                                                    Update
                                                </button>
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
    </div>

</body>

</html>