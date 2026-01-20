<?php
require 'conn/config.php';

$jobId = isset($_GET['job_id']) ? (int) $_GET['job_id'] : 0;
if ($jobId <= 0) {
    header('Location: customer_track.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT 
        j.*, 
        dm.model_name as phone_model, 
        b.brand_name as phone_brand, 
        p.amount as agreed_price, 
        p.paid_at,
        u.name as customer_name
    FROM jobs j
    JOIN brands b ON j.brand_id = b.brand_id
    JOIN device_models dm ON j.model_id = dm.model_id
    JOIN users u ON j.customer_id = u.user_id
    LEFT JOIN payments p ON j.job_id = p.job_id
    WHERE j.job_id = :id
");
$stmt->execute([':id' => $jobId]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$job) {
    header('Location: customer_track.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt_Job_#<?php echo htmlspecialchars($job['job_id']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #f5f9ff 50%, #ffffff 100%);
            min-height: 100vh;
        }

        .receipt-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .receipt-card {
            background: white;
            box-shadow: 0 10px 40px rgba(37, 99, 235, 0.15);
        }

        .success-badge {
            animation: pulse-success 2s ease-in-out infinite;
        }

        @keyframes pulse-success {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        /* High-quality PDF Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background-color: white !important;
                color: black !important;
            }

            .receipt-card {
                background: white !important;
                border: 1px solid #e2e8f0 !important;
                box-shadow: none !important;
                color: black !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .text-gray-600,
            .text-gray-700 {
                color: #475569 !important;
            }

            .text-blue-600,
            .text-blue-700,
            .text-blue-900 {
                color: #1e40af !important;
            }

            .bg-blue-600,
            .bg-gradient-to-r {
                background: #2563eb !important;
                color: white !important;
            }

            .border-blue-200 {
                border-color: #bfdbfe !important;
            }
        }
    </style>
</head>

<body class="min-h-screen">

    <div class="no-print">
        <?php include 'navbarcustomer.php'; ?>
    </div>

    <div class="container mx-auto px-4 pt-24 pb-12">
        <div class="max-w-2xl mx-auto">

            <div id="receipt-content" class="receipt-card border-2 border-blue-100 rounded-3xl overflow-hidden">

                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-white font-black text-3xl tracking-tight flex items-center gap-2">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                            JomRepairShop
                        </h1>
                        <p class="text-blue-100 text-sm font-semibold uppercase tracking-wide mt-1">✓ Official Payment
                            Receipt</p>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-100 text-xs font-bold uppercase tracking-wider">Date Issued</p>
                        <p class="text-white font-mono font-bold text-lg mt-1">
                            <?php echo isset($job['paid_at']) ? date('d M Y', strtotime($job['paid_at'])) : date('d M Y'); ?>
                        </p>
                    </div>
                </div>

                <div class="p-8 md:p-12 space-y-8">

                    <!-- Success Badge -->
                    <div class="flex justify-center -mt-4 mb-6">
                        <div
                            class="success-badge bg-emerald-50 border-2 border-emerald-500 rounded-full px-6 py-3 flex items-center gap-2">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-emerald-700 font-bold text-sm uppercase tracking-wide">Payment
                                Successful</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-start border-b-2 border-blue-100 pb-6">
                        <div>
                            <p class="text-blue-600 text-xs font-bold uppercase tracking-widest mb-2">Receipt For</p>
                            <h2 class="text-2xl font-bold text-gray-900">
                                <?php echo htmlspecialchars($job['customer_name']); ?>
                            </h2>
                        </div>
                        <div class="text-right">
                            <p class="text-blue-600 text-xs font-bold uppercase tracking-widest mb-2">Job ID</p>
                            <p class="receipt-mono text-2xl font-bold text-blue-600">
                                #<?php echo str_pad($job['job_id'], 5, '0', STR_PAD_LEFT); ?></p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Device Model</span>
                            <span
                                class="text-gray-900 font-semibold"><?php echo htmlspecialchars($job['phone_model']); ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Phone Brand</span>
                            <span
                                class="text-gray-900 font-semibold"><?php echo htmlspecialchars($job['phone_brand']); ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Service Status</span>
                            <span
                                class="px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-sm font-bold uppercase">✓
                                Paid</span>
                        </div>

                        <div
                            class="pt-6 mt-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border-2 border-blue-200">
                            <div class="flex justify-between items-center">
                                <span class="text-blue-900 font-bold text-lg">Total Paid</span>
                                <span class="receipt-mono text-4xl font-black text-blue-600">RM
                                    <?php echo number_format((float) $job['agreed_price'], 2); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 p-6 rounded-2xl border-2 border-blue-100">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-sm text-gray-700 leading-relaxed">
                                Thank you for choosing <span class="text-blue-700 font-bold">JomRepairShop</span>.
                                Please
                                present this digital or printed receipt upon device collection. All hardware repairs
                                include
                                a <span class="font-semibold">30-day limited warranty</span> unless stated otherwise.
                            </p>
                        </div>
                    </div>

                    <div class="hidden print:block pt-12">
                        <div class="flex justify-between">
                            <div class="text-center w-40 border-t-2 border-gray-300 pt-2">
                                <p class="text-[10px] text-gray-600 uppercase font-semibold">Customer Signature</p>
                            </div>
                            <div class="text-center w-40 border-t-2 border-gray-300 pt-2">
                                <p class="text-[10px] text-gray-600 uppercase font-semibold">Shop Stamp</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="no-print mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="window.print()"
                    class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-blue-600 text-white px-6 py-4 font-bold hover:bg-blue-700 transition-all shadow-lg hover:shadow-xl hover:shadow-blue-600/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print / Save as PDF
                </button>

                <a href="customer_track.php"
                    class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-white text-gray-700 px-6 py-4 font-bold hover:bg-gray-50 transition-all border-2 border-gray-200 hover:border-blue-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Tracking
                </a>
            </div>

        </div>
    </div>

</body>

</html>