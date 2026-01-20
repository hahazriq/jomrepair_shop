<?php
require 'conn/config.php';

$jobId = isset($_POST['job_id']) ? (int) $_POST['job_id'] : (isset($_GET['job_id']) ? (int) $_GET['job_id'] : 0);
if ($jobId <= 0) {
    header('Location: customer_track.php');
    exit;
}

// Fetch job
// Fetch job with device details and payment info
$stmt = $pdo->prepare("
    SELECT 
        j.*, 
        dm.model_name as phone_model, 
        b.brand_name as brand, 
        p.amount as agreed_price,
        p.payment_status,
        u.name as customer_name,
        u.email as customer_email,
        cp.phone as customer_phone
    FROM jobs j
    JOIN brands b ON j.brand_id = b.brand_id
    JOIN device_models dm ON j.model_id = dm.model_id
    JOIN users u ON j.customer_id = u.user_id
    JOIN customer_profiles cp ON u.user_id = cp.user_id
    JOIN payments p ON j.job_id = p.job_id
    WHERE j.job_id = :id
");
$stmt->execute([':id' => $jobId]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    header('Location: customer_track.php');
    exit;
}

// Check if already paid
if (strtolower($job['payment_status'] ?? '') === 'paid') {
    header('Location: customer_receipt.php?job_id=' . $jobId);
    exit;
}

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real system, you would:
    // 1. Validate all form data
    // 2. Integrate with actual payment gateway API (e.g., Stripe, PayPal, iPay88, etc.)
    // 3. Process the payment
    // 4. Handle payment response

    // Update PAYMENTS table, not jobs
    $upd = $pdo->prepare("
        UPDATE payments 
        SET payment_status = 'Paid', payment_method = :method, paid_at = NOW()
        WHERE job_id = :id
    ");
    // assuming we capture payment method
    $method = $_POST['payment_method'] ?? 'card';
    $upd->execute([':id' => $jobId, ':method' => $method]);

    header('Location: customer_receipt.php?job_id=' . $jobId);
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment - Job #<?php echo htmlspecialchars($job['job_id']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd 0%, #f5f9ff 50%, #ffffff 100%);
            min-height: 100vh;
        }

        .payment-method-card {
            transition: all 0.3s ease;
            background: white;
        }

        .payment-method-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
        }

        .payment-method-card.selected {
            border-color: #2563eb;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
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

<body>
    <?php include 'navbarcustomer.php'; ?>

    <div class="px-6 pt-20 pb-12 lg:px-8 max-w-4xl mx-auto">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-blue-900 mb-2">
                🔒 Secure Payment Gateway
            </h1>
            <p class="text-gray-600 text-base">Complete your payment securely and safely</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="card-white rounded-2xl p-6 shadow-lg sticky top-24 transition-shadow">
                    <h2 class="text-lg font-bold text-blue-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        Order Summary
                    </h2>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 font-medium">Job ID:</span>
                            <span class="text-gray-900 font-semibold">#<?php echo htmlspecialchars($job['job_id']); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 font-medium">Phone Model:</span>
                            <span class="text-gray-900 font-semibold"><?php echo htmlspecialchars($job['phone_model']); ?></span>
                        </div>
                        <?php if (isset($job['service_type']) && !empty($job['service_type'])): ?>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 font-medium">Service:</span>
                                <span class="text-gray-900 font-semibold"><?php echo htmlspecialchars($job['service_type']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="border-t-2 border-blue-100 pt-4 mt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 text-sm font-semibold">Total Amount:</span>
                            <span class="text-3xl font-bold text-blue-600">
                                RM <?php echo number_format((float) $job['agreed_price'], 2); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="lg:col-span-2">
                <form method="post" id="paymentForm" class="space-y-6">
                    <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($job['job_id']); ?>">
                    <!-- Customer Information -->
                    <div class="card-white rounded-2xl p-6 shadow-lg transition-shadow">
                        <h2 class="text-lg font-bold text-blue-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Customer Information
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Full Name *
                                </label>
                                <input type="text" id="customer_name" name="customer_name"
                                    value="<?php echo htmlspecialchars($job['customer_name']); ?>" required
                                    class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label for="customer_email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email Address *
                                </label>
                                <input type="email" id="customer_email" name="customer_email" required
                                    placeholder="your.email@example.com"
                                    class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label for="customer_phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Phone Number *
                                </label>
                                <input type="tel" id="customer_phone" name="customer_phone"
                                    value="<?php echo htmlspecialchars($job['customer_phone'] ?? ''); ?>" required
                                    placeholder="01X-XXX XXXX"
                                    class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Selection -->
                    <div class="card-white rounded-2xl p-6 shadow-lg transition-shadow">
                        <h2 class="text-lg font-bold text-blue-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Select Payment Method
                        </h2>
                        <div class="space-y-3">
                            <!-- FPX Option -->
                            <div class="payment-method-card border-2 border-blue-200 rounded-xl p-4 cursor-pointer"
                                onclick="selectPaymentMethod('fpx')">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="payment_method" value="fpx" id="method_fpx"
                                        class="w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <div class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-gray-900 font-semibold">FPX (Online Banking)</span>
                                            <span
                                                class="text-xs text-blue-700 bg-blue-100 px-3 py-1 rounded-full font-semibold">Instant</span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1">Pay directly from your bank account</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Credit/Debit Card Option -->
                            <div class="payment-method-card border-2 border-blue-200 rounded-xl p-4 cursor-pointer"
                                onclick="selectPaymentMethod('card')">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="payment_method" value="card" id="method_card"
                                        class="w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <div class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-gray-900 font-semibold">Credit / Debit Card</span>
                                            <div class="flex gap-1">
                                                <span
                                                    class="text-xs text-gray-700 bg-gray-100 px-2 py-1 rounded font-medium">Visa</span>
                                                <span
                                                    class="text-xs text-gray-700 bg-gray-100 px-2 py-1 rounded font-medium">Mastercard</span>
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1">Pay with your credit or debit card</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- FPX Details -->
                        <div id="fpx_details" class="mt-4 p-4 bg-blue-50 rounded-xl border border-blue-100 hidden">
                            <label for="bank_select" class="block text-sm font-semibold text-gray-700 mb-2">
                                Select Your Bank *
                            </label>
                            <select id="bank_select" name="bank"
                                class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                <option value="">Choose your bank...</option>
                                <option value="maybank">Maybank</option>
                                <option value="cimb">CIMB Bank</option>
                                <option value="publicbank">Public Bank</option>
                                <option value="rhb">RHB Bank</option>
                                <option value="hongleong">Hong Leong Bank</option>
                                <option value="ambank">AmBank</option>
                                <option value="bsn">Bank Simpanan Nasional</option>
                                <option value="affin">Affin Bank</option>
                                <option value="alliance">Alliance Bank</option>
                                <option value="uob">UOB Malaysia</option>
                            </select>
                        </div>

                        <!-- Card Details -->
                        <div id="card_details" class="mt-4 p-4 bg-blue-50 rounded-xl border border-blue-100 hidden">
                            <div class="space-y-4">
                                <div>
                                    <label for="card_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Card Number *
                                    </label>
                                    <input type="text" id="card_number" name="card_number"
                                        placeholder="1234 5678 9012 3456" maxlength="19"
                                        class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all font-mono">
                                </div>
                                <div>
                                    <label for="card_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Cardholder Name *
                                    </label>
                                    <input type="text" id="card_name" name="card_name" placeholder="Name on card"
                                        class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="expiry_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                            Expiry Date *
                                        </label>
                                        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY"
                                            maxlength="5"
                                            class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all font-mono">
                                    </div>
                                    <div>
                                        <label for="cvv" class="block text-sm font-semibold text-gray-700 mb-2">
                                            CVV *
                                        </label>
                                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4"
                                            class="w-full rounded-xl bg-white border-2 border-blue-200 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition-all font-mono">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Notice -->
                    <div class="card-white rounded-2xl p-5 shadow-lg border-2 border-blue-100 transition-shadow">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-900 font-bold">🔐 Secure Payment</p>
                                <p class="text-xs text-gray-600 mt-1">
                                    Your payment information is encrypted and secure. This is a demo environment - in
                                    production,
                                    this would connect to a certified payment gateway provider.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn" disabled
                        class="w-full rounded-xl bg-blue-600 px-6 py-4 text-lg font-bold text-white hover:bg-blue-700 disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed transition-all shadow-lg hover:shadow-xl hover:shadow-blue-600/30">
                        <span id="btnText">Select a payment method to continue</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function selectPaymentMethod(method) {
            // Update radio buttons
            document.getElementById('method_' + method).checked = true;

            // Update card styling
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');

            // Show/hide payment details
            document.getElementById('fpx_details').classList.add('hidden');
            document.getElementById('card_details').classList.add('hidden');

            if (method === 'fpx') {
                document.getElementById('fpx_details').classList.remove('hidden');
                document.getElementById('bank_select').required = true;
                // Remove card field requirements
                document.getElementById('card_number').required = false;
                document.getElementById('card_name').required = false;
                document.getElementById('expiry_date').required = false;
                document.getElementById('cvv').required = false;
            } else if (method === 'card') {
                document.getElementById('card_details').classList.remove('hidden');
                document.getElementById('bank_select').required = false;
                // Add card field requirements
                document.getElementById('card_number').required = true;
                document.getElementById('card_name').required = true;
                document.getElementById('expiry_date').required = true;
                document.getElementById('cvv').required = true;
            }

            // Enable submit button
            document.getElementById('submitBtn').disabled = false;
            document.getElementById('btnText').textContent = 'Proceed to Payment - RM <?php echo number_format((float) $job['agreed_price'], 2); ?>';
        }

        // Format card number with spaces
        document.getElementById('card_number')?.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });

        // Format expiry date
        document.getElementById('expiry_date')?.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Only allow numbers for CVV
        document.getElementById('cvv')?.addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        // Form validation
        document.getElementById('paymentForm').addEventListener('submit', function (e) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');

            if (!paymentMethod) {
                e.preventDefault();
                alert('Please select a payment method');
                return false;
            }

            // Additional validation could be added here
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('btnText').textContent = 'Processing payment...';
        });
    </script>

</body>

</html>