<?php
require 'conn/config.php';

$job = null;
$error = '';

$job_id = trim($_POST['job_id'] ?? $_GET['job_id'] ?? '');
$phone = trim($_POST['customer_phone'] ?? $_GET['phone'] ?? '');

if ($job_id !== '' && $phone !== '') {
    $sql = "SELECT 
                    j.job_id, u.name as customer_name, cp.phone as customer_phone, j.phase, j.problem_description, j.created_at,
                    b.brand_name as brand, dm.model_name as model, co.color_name as color, 
                    p.amount as agreed_price, p.payment_status
                FROM jobs j
                JOIN users u ON j.customer_id = u.user_id
                JOIN customer_profiles cp ON u.user_id = cp.user_id
                JOIN brands b ON j.brand_id = b.brand_id
                JOIN device_models dm ON j.model_id = dm.model_id
                LEFT JOIN colors co ON j.color_id = co.color_id
                LEFT JOIN payments p ON j.job_id = p.job_id
                WHERE j.job_id = :id AND cp.phone = :phone";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $job_id, ':phone' => $phone]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        $error = 'No matching job found. Please check your Job ID and phone number.';
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type'])) {
            $action = $_POST['action_type'];
            $action_taken = false;

            if ($action === 'agree_repair') {
                $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Pending', 'Customer AGREED to repair quote and T&C. Redirecting to payment.', ?)")->execute([$job_id, $job['customer_id'] ?? null]);
                // Redirect to payment page
                header("Location: customer_payment.php?job_id=" . urlencode($job_id));
                exit;
            } elseif ($action === 'cancel_repair') {
                $upd = $pdo->prepare("UPDATE jobs SET phase = 'Cancelled' WHERE job_id = :id");
                $upd->execute([':id' => $job_id]);
                $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Cancelled', 'Customer CANCELLED repair. Device ready for pickup next day.', ?)")->execute([$job_id, $job['customer_id'] ?? null]);
                // Redirect to cancellation receipt
                header("Location: customer_cancellation_receipt.php?job_id=" . urlencode($job_id) . "&phone=" . urlencode($phone));
                exit;
            } elseif ($action === 'confirm_pickup') {
                $pdo->prepare("INSERT INTO job_status_history (job_id, status, note, changed_by) VALUES (?, 'Pickup', 'Customer confirmed pickup arrangement.', ?)")->execute([$job_id, $job['customer_id'] ?? null]);
                $action_taken = true;
            }

            if ($action_taken) {
                header("Location: customer_track.php?job_id=" . urlencode($job_id) . "&phone=" . urlencode($phone));
                exit;
            }
        }

        $stmtHist = $pdo->prepare("SELECT * FROM job_status_history WHERE job_id = ? ORDER BY changed_at DESC");
        $stmtHist->execute([$job['job_id']]);
        $history = $stmtHist->fetchAll(PDO::FETCH_ASSOC);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = 'Please enter both job ID and phone number.';
}

$checkerDiagnosis = '';
if (!empty($history)) {
    foreach ($history as $h) {
        if ($h['status'] === 'Pending' || $h['status'] === 'Checking') {
            $checkerDiagnosis = $h['note'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track My Phone - JomRepair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen text-slate-900 selection:bg-cyan-500 selection:text-white">
    <?php include 'navbarcustomer.php'; ?>

    <div class="px-4 pt-32 pb-24 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <div
                class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-cyan-600 mb-4 shadow-xl shadow-cyan-900/20">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <h1 class="text-3xl font-black text-slate-900 mb-2 tracking-tight">Track Your Repair</h1>
            <p class="text-slate-500 text-lg">Enter your details to see real-time engineering updates.</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 mb-10">
            <form method="post" class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="job_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Job
                            ID</label>
                        <input type="number" id="job_id" name="job_id" required
                            value="<?php echo htmlspecialchars($_POST['job_id'] ?? ''); ?>"
                            class="block w-full rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-cyan-500 focus:bg-white focus:border-cyan-500 outline-none transition-all"
                            placeholder="e.g., 12345" />
                    </div>

                    <div class="space-y-2">
                        <label for="customer_phone"
                            class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Phone
                            Number</label>
                        <input type="text" id="customer_phone" name="customer_phone" required
                            value="<?php echo htmlspecialchars($_POST['customer_phone'] ?? ''); ?>"
                            class="block w-full rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-cyan-500 focus:bg-white focus:border-cyan-500 outline-none transition-all"
                            placeholder="Used during submission" />
                    </div>
                </div>

                <?php if ($error): ?>
                    <div
                        class="rounded-xl bg-red-50 border border-red-100 px-4 py-3 flex items-center gap-3 text-red-700 text-sm font-medium">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <button type="submit"
                    class="w-full rounded-xl bg-cyan-600 px-6 py-4 text-sm font-bold tracking-wider uppercase text-white shadow-lg shadow-cyan-900/20 hover:bg-cyan-500 transition-all active:scale-[0.98]">
                    Track Status
                </button>
            </form>
        </div>

        <?php if ($job): ?>
            <?php
            // Determine if this is a cancelled job
            $isCancelled = $job['phase'] === 'Cancelled';
            $hasCancelledHistory = false;
            if (!empty($history)) {
                foreach ($history as $h) {
                    if ($h['status'] === 'Cancelled') {
                        $hasCancelledHistory = true;
                        break;
                    }
                }
            }
            $isCancelled = $hasCancelledHistory || $job['phase'] === 'Cancelled';

            // Define phases based on whether job was cancelled
            if ($isCancelled) {
                $phases = ['Submitted' => 1, 'Checking' => 2, 'Pending' => 3, 'Cancelled' => 4, 'Pickup' => 5, 'Completed' => 6];
                $phaseLabels = ['Submitted' => 'Submitted', 'Checking' => 'Diagnosis', 'Pending' => 'Quote', 'Cancelled' => 'Cancelled', 'Pickup' => 'Ready', 'Completed' => 'Done'];
            } else {
                $phases = ['Submitted' => 1, 'Checking' => 2, 'Pending' => 3, 'Repairing' => 4, 'Pickup' => 5, 'Completed' => 6];
                $phaseLabels = ['Submitted' => 'Submitted', 'Checking' => 'Diagnosis', 'Pending' => 'Quote', 'Repairing' => 'Repairing', 'Pickup' => 'Ready', 'Completed' => 'Done'];
            }

            $currentPhaseNum = $phases[$job['phase']] ?? 1;
            $paymentStatus = strtolower($job['payment_status'] ?? 'pending');
            $paymentBadge = $paymentStatus === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700';
            ?>

            <div class="space-y-8">
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">Technician Progress</h3>
                    <div class="relative flex justify-between">
                        <?php
                        foreach ($phaseLabels as $key => $label):
                            $isActive = isset($phases[$key]) && $phases[$key] <= $currentPhaseNum;
                            $isCurrent = $job['phase'] === $key;

                            if ($isCancelled && $key === 'Cancelled') {
                                $colorClass = 'bg-red-600';
                                $textColorClass = 'text-red-600';
                            } else {
                                $colorClass = 'bg-cyan-600';
                                $textColorClass = 'text-cyan-600';
                            }

                            ?>
                            <div class="flex flex-col items-center z-10 flex-1 relative group">
                                <div
                                    class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500 <?php echo $isActive ? $colorClass . ' text-white shadow-lg scale-110' : 'bg-slate-100 text-slate-400 border border-slate-200'; ?>">
                                    <?php if ($isActive): ?>
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" />
                                        </svg>
                                    <?php else: ?>
                                        <span class="text-xs font-bold font-mono"><?php echo $phases[$key] ?? ''; ?></span>
                                    <?php endif; ?>
                                </div>
                                <span
                                    class="text-[10px] mt-3 font-bold uppercase tracking-wide <?php echo $isCurrent ? $textColorClass : 'text-slate-400'; ?>"><?php echo $label; ?></span>
                            </div>
                        <?php endforeach; ?>
                        <div class="absolute top-5 h-1 bg-slate-100 -z-0 rounded-full overflow-hidden"
                            style="left: calc(100% / 12); right: calc(100% / 12);">
                            <div class="h-full <?php echo $isCancelled ? 'bg-red-600' : 'bg-cyan-600'; ?> transition-all duration-700 ease-out"
                                style="width: <?php echo (($currentPhaseNum - 1) / 5) * 100; ?>%"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-slate-50 px-8 py-6 border-b border-slate-200 flex justify-between items-center">
                        <div>
                            <span class="text-[10px] font-bold text-cyan-600 uppercase tracking-widest">Order Details</span>
                            <h2 class="text-xl font-bold text-slate-900 font-mono">Job
                                #<?php echo htmlspecialchars($job['job_id']); ?></h2>
                        </div>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold <?php echo $paymentBadge; ?> uppercase tracking-wider">
                            <?php echo strtoupper($paymentStatus); ?>
                        </span>
                    </div>

                    <div class="p-8 grid md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label
                                    class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Customer</label>
                                <p class="text-slate-900 font-semibold">
                                    <?php echo htmlspecialchars($job['customer_name']); ?>
                                </p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Device
                                    Specs</label>
                                <p class="text-slate-900 font-semibold">
                                    <?php echo htmlspecialchars($job['brand'] . ' ' . $job['model']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Estimated
                                    Cost</label>
                                <p class="text-3xl font-black text-slate-900">RM
                                    <?php echo number_format((float) $job['agreed_price'], 2); ?>
                                </p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Phase</label>
                                <span
                                    class="inline-block mt-1 px-3 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-md uppercase">
                                    <?php echo htmlspecialchars($job['phase']); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="px-8 pb-8 space-y-4">
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Reported
                                Issue</label>
                            <p class="text-sm text-slate-700 mt-1 font-medium">
                                <?php echo htmlspecialchars($job['problem_description']); ?>
                            </p>
                        </div>
                        <?php if ($checkerDiagnosis): ?>
                            <div class="p-4 bg-cyan-50 rounded-xl border border-cyan-100">
                                <label
                                    class="text-[10px] font-bold text-cyan-600 uppercase tracking-widest flex items-center gap-2">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Technician Diagnosis
                                </label>
                                <p class="text-sm text-cyan-900 mt-2 font-medium">
                                    <?php echo nl2br(htmlspecialchars($checkerDiagnosis)); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($paymentStatus === 'paid'): ?>
                        <div class="px-8 pb-8">
                            <div
                                class="p-4 bg-sky-50/50 rounded-xl border border-sky-100 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-[10px] font-bold text-sky-500 uppercase tracking-widest">Payment Complete</p>
                                    <p class="text-xs text-sky-900 font-semibold mt-0.5">Official receipt available for download
                                    </p>
                                </div>
                                <a href="customer_receipt.php?job_id=<?php echo $job['job_id']; ?>"
                                    class="flex-shrink-0 inline-flex items-center gap-2 px-4 py-2 bg-white text-sky-600 text-xs font-bold uppercase tracking-wider rounded-lg border border-sky-200 shadow-sm hover:shadow-md hover:border-sky-300 transition-all group">
                                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    Download Receipt
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $customerAgreed = false;
                    if (!empty($history)) {
                        foreach ($history as $h)
                            if (stripos($h['note'], 'Customer AGREED') !== false)
                                $customerAgreed = true;
                    }

                    if ($job['phase'] === 'Pending' && !$customerAgreed): ?>
                        <div class="p-8 bg-slate-900 border-t border-slate-800">
                            <p class="text-white text-sm font-medium mb-4 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></span>
                                Permission Required: Proceed with repair at agreed price?
                            </p>
                            <div class="flex gap-4">
                                <button type="button" id="agreeBtn"
                                    class="flex-1 bg-cyan-600 text-white font-bold py-3 rounded-lg hover:bg-cyan-500 transition-colors uppercase tracking-wider text-sm shadow-lg shadow-cyan-900/20">Authorize
                                    Repair</button>
                                <form method="post" class="flex-1">
                                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                    <input type="hidden" name="customer_phone" value="<?php echo $job['customer_phone']; ?>">
                                    <input type="hidden" name="action_type" value="cancel_repair">
                                    <button type="submit"
                                        class="w-full bg-slate-800 text-slate-300 font-bold py-3 rounded-lg hover:bg-red-600 hover:text-white transition-colors uppercase tracking-wider text-sm border border-slate-700">Decline</button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Terms & Conditions Modal -->
    <div id="tcModal"
        class="hidden fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div
            class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden animate-fadeIn border border-slate-200">
            <!-- Modal Header -->
            <div class="bg-slate-50 px-8 py-6 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900">Terms of Service</h2>
                    </div>
                    <button type="button" id="closeModal" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Content -->
            <div class="p-8 overflow-y-auto max-h-[50vh]">
                <div class="space-y-6">
                    <!-- Introduction -->
                    <div class="bg-cyan-50 border-l-4 border-cyan-500 p-4 rounded-r-lg">
                        <p class="text-sm text-cyan-900 font-medium">
                            Please acknowledge the following service protocols.
                        </p>
                    </div>

                    <!-- Terms List -->
                    <div class="space-y-6">
                        <div>
                            <h3
                                class="font-bold text-slate-900 mb-2 flex items-center gap-3 text-sm uppercase tracking-wide">
                                <span
                                    class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-xs font-bold font-mono">01</span>
                                Cost Agreement
                            </h3>
                            <p class="text-sm text-slate-500 ml-9 leading-relaxed">
                                You agree to the quoted service fee of <strong>RM
                                    <?php echo number_format((float) $job['agreed_price'], 2); ?></strong>.
                            </p>
                        </div>

                        <div>
                            <h3
                                class="font-bold text-slate-900 mb-2 flex items-center gap-3 text-sm uppercase tracking-wide">
                                <span
                                    class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-xs font-bold font-mono">02</span>
                                Warranty Protocol
                            </h3>
                            <p class="text-sm text-slate-500 ml-9 mb-2">
                                <strong class="text-emerald-600">7-Day Limited Warranty</strong> applies to:
                            </p>
                            <ul
                                class="text-sm text-slate-500 ml-9 space-y-1 list-disc list-inside marker:text-cyan-500">
                                <li>Replaced components</li>
                                <li>Specific workmanship defects</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-slate-50 px-8 py-6 border-t border-slate-200">
                <form method="post" id="tcForm">
                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                    <input type="hidden" name="customer_phone" value="<?php echo $job['customer_phone']; ?>">
                    <input type="hidden" name="action_type" value="agree_repair">

                    <div class="flex items-start gap-3 mb-6">
                        <input type="checkbox" id="agreeCheckbox"
                            class="mt-1 w-5 h-5 text-cyan-600 border-slate-300 rounded focus:ring-2 focus:ring-cyan-500">
                        <label for="agreeCheckbox" class="text-sm text-slate-600 cursor-pointer font-medium">
                            I accept the Terms & Conditions and authorize the repair.
                        </label>
                    </div>

                    <div class="flex gap-4">
                        <button type="button" id="cancelBtn"
                            class="flex-1 bg-white text-slate-700 font-bold py-3 rounded-lg hover:bg-slate-50 transition-colors border border-slate-300 uppercase tracking-wider text-xs">
                            Cancel
                        </button>
                        <button type="submit" id="proceedBtn" disabled
                            class="flex-1 bg-cyan-600 text-white font-bold py-3 rounded-lg hover:bg-cyan-500 transition-colors disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed uppercase tracking-wider text-xs shadow-lg shadow-cyan-900/10">
                            Proceed to Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Get elements
        const agreeBtn = document.getElementById('agreeBtn');
        const tcModal = document.getElementById('tcModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const agreeCheckbox = document.getElementById('agreeCheckbox');
        const proceedBtn = document.getElementById('proceedBtn');

        // Show modal when Agree & Repair is clicked
        if (agreeBtn) {
            agreeBtn.addEventListener('click', function () {
                tcModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
        }

        // Close modal functions
        function closeModalFunc() {
            tcModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            agreeCheckbox.checked = false;
            proceedBtn.disabled = true;
        }

        if (closeModal) {
            closeModal.addEventListener('click', closeModalFunc);
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', closeModalFunc);
        }

        // Close modal when clicking outside
        tcModal.addEventListener('click', function (e) {
            if (e.target === tcModal) {
                closeModalFunc();
            }
        });

        // Enable/disable proceed button based on checkbox
        if (agreeCheckbox) {
            agreeCheckbox.addEventListener('change', function () {
                proceedBtn.disabled = !this.checked;
            });
        }
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.2s ease-out;
        }
    </style>
</body>

</html>