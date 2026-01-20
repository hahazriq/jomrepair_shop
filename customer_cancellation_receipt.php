<?php
require 'conn/config.php';

$job_id = isset($_GET['job_id']) ? (int) $_GET['job_id'] : 0;
$phone = isset($_GET['phone']) ? trim($_GET['phone']) : '';

if ($job_id <= 0 || empty($phone)) {
    header('Location: customer_track.php');
    exit;
}

// Fetch job details
$sql = "SELECT 
            j.job_id, u.name as customer_name, cp.phone as customer_phone, j.phase, 
            j.problem_description, j.created_at,
            b.brand_name as brand, dm.model_name as model, co.color_name as color,
            p.amount as agreed_price
        FROM jobs j
        JOIN users u ON j.customer_id = u.user_id
        JOIN customer_profiles cp ON u.user_id = cp.user_id
        JOIN brands b ON j.brand_id = b.brand_id
        JOIN device_models dm ON j.model_id = dm.model_id
        LEFT JOIN colors co ON j.color_id = co.color_id
        LEFT JOIN payments p ON j.job_id = p.job_id
        WHERE j.job_id = :id AND cp.phone = :phone AND j.phase = 'Cancelled'";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $job_id, ':phone' => $phone]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    header('Location: customer_track.php');
    exit;
}

// Calculate pickup date (next day)
$pickupDate = date('l, F j, Y', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancellation Receipt - JomRepair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-900">
    <?php include 'navbarcustomer.php'; ?>

    <div class="px-4 pt-24 pb-16 sm:px-6 lg:px-8 max-w-3xl mx-auto">
        <!-- Receipt Container -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-600 to-orange-600 px-8 py-10 text-center">
                <div
                    class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold text-white mb-2">Cancellation Receipt</h1>
                <p class="text-white/90 text-sm">Job #
                    <?php echo htmlspecialchars($job['job_id']); ?>
                </p>
            </div>

            <!-- Receipt Details -->
            <div class="p-8 space-y-8">
                <!-- Important Notice -->
                <div class="bg-orange-50 border-l-4 border-orange-500 p-6 rounded-r-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-orange-500 flex-shrink-0 mt-0.5" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h3 class="font-bold text-orange-900 mb-1">Repair Job Cancelled</h3>
                            <p class="text-sm text-orange-800">Your repair request has been cancelled. Please collect
                                your device on the scheduled pickup date below.</p>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Customer Information</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm text-slate-500">Customer Name</label>
                            <p class="text-lg font-semibold text-slate-900">
                                <?php echo htmlspecialchars($job['customer_name']); ?>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm text-slate-500">Phone Number</label>
                            <p class="text-lg font-semibold text-slate-900">
                                <?php echo htmlspecialchars($job['customer_phone']); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Device Information -->
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Device Information</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm text-slate-500">Device</label>
                            <p class="text-lg font-semibold text-slate-900">
                                <?php echo htmlspecialchars($job['brand'] . ' ' . $job['model']); ?>
                            </p>
                        </div>
                        <?php if ($job['color']): ?>
                            <div>
                                <label class="text-sm text-slate-500">Color</label>
                                <p class="text-lg font-semibold text-slate-900">
                                    <?php echo htmlspecialchars($job['color']); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4">
                        <label class="text-sm text-slate-500">Reported Issue</label>
                        <p class="text-base text-slate-700 mt-1">
                            <?php echo htmlspecialchars($job['problem_description']); ?>
                        </p>
                    </div>
                </div>

                <!-- Pickup Information -->
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-blue-900 text-lg mb-1">Scheduled Pickup Date</h3>
                            <p class="text-2xl font-extrabold text-blue-600 mb-2">
                                <?php echo $pickupDate; ?>
                            </p>
                            <p class="text-sm text-blue-800">Please bring this receipt or your Job ID when collecting
                                your device.</p>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="border-t border-slate-200 pt-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Important Notes</h3>
                    <ul class="space-y-2 text-sm text-slate-600">
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Your device will be ready for pickup on <strong>
                                    <?php echo $pickupDate; ?>
                                </strong></span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Please bring a valid ID and this receipt or your Job ID number</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>No charges will be applied for this cancellation</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Devices not collected within 30 days may be disposed of</span>
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 no-print">
                    <button onclick="window.print()"
                        class="flex-1 bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-100 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Print Receipt
                    </button>
                    <a href="customer_track.php?job_id=<?php echo $job_id; ?>&phone=<?php echo urlencode($phone); ?>"
                        class="flex-1 bg-slate-600 text-white font-bold py-4 rounded-xl hover:bg-slate-700 transition-colors text-center">
                        Back to Tracking
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-slate-50 px-8 py-6 border-t border-slate-200 text-center">
                <p class="text-sm text-slate-500">Thank you for choosing JomRepair</p>
                <p class="text-xs text-slate-400 mt-1">For inquiries, please contact us with your Job ID</p>
            </div>
        </div>
    </div>
</body>

</html>