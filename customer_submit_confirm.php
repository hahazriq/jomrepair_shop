<?php
session_start();
require 'conn/config.php';

$uploadDir = __DIR__ . '/uploads/';
$uploadUrlPrefix = 'uploads/';

// --- LOGIC SECTION (Backend logic remains untouched) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['confirm'])) {
    $data = [
        'customer_name' => trim($_POST['customer_name'] ?? ''),
        'customer_email' => trim($_POST['customer_email'] ?? ''),
        'customer_phone' => trim($_POST['customer_phone'] ?? ''),
        'category_id' => trim($_POST['category_id'] ?? ''),
        'phone_brand' => trim($_POST['phone_brand'] ?? ''),
        'phone_model' => trim($_POST['phone_model'] ?? ''),
        'phone_color' => trim($_POST['phone_color'] ?? ''),
        'fault_desc' => trim($_POST['fault_desc'] ?? ''),
        'image_path' => null,
    ];

    $errors = [];
    foreach (['customer_name', 'customer_email', 'customer_phone', 'category_id', 'phone_brand', 'phone_model', 'phone_color', 'fault_desc'] as $field) {
        if ($data[$field] === '') {
            $errors[] = 'Please fill in all required fields.';
            break;
        }
    }

    if (!empty($_FILES['photo']['name'])) {
        if ($_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                $errors[] = 'Image must be JPG, PNG, GIF or WEBP.';
            } else {
                $newName = 'job_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
                if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
                $targetPath = $uploadDir . $newName;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
                    $data['image_path'] = $uploadUrlPrefix . $newName;
                } else {
                    $errors[] = 'Failed to save uploaded image.';
                }
            }
        }
    }

    if ($errors) {
        $_SESSION['form_error'] = implode(' ', $errors);
        $_SESSION['old_input'] = $data;
        header('Location: customer_submit.php');
        exit;
    }
    $_SESSION['customer_submit_data'] = $data;

} elseif (isset($_POST['confirm']) && isset($_SESSION['customer_submit_data'])) {
    $data = $_SESSION['customer_submit_data'];

    try {
        $pdo->beginTransaction();
        $name = $data['customer_name'];
        $email = $data['customer_email'];
        $phone = $data['customer_phone'];
        $brandId = $data['phone_brand'];
        $categoryId = $data['category_id'];
        $modelId = $data['phone_model'];
        $colorId = $data['phone_color'];

        $stmtUser = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmtUser->execute([$email]);
        $existingUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            $userId = $existingUser['user_id'];
        } else {
            $stmtNewUser = $pdo->prepare("INSERT INTO users (name, email, role) VALUES (?, ?, 'customer')");
            $stmtNewUser->execute([$name, $email]);
            $userId = $pdo->lastInsertId();
            $stmtProfile = $pdo->prepare("INSERT INTO customer_profiles (user_id, phone) VALUES (?, ?)");
            $stmtProfile->execute([$userId, $phone]);
        }

        $sqlJob = "INSERT INTO jobs (customer_id, brand_id, model_id, color_id, problem_description, phase)
                    VALUES (:uid, :bid, :mid, :cid, :prob, 'Submitted')";
        $stmtJob = $pdo->prepare($sqlJob);
        $stmtJob->execute([
            ':uid' => $userId, ':bid' => $brandId, ':mid' => $modelId, ':cid' => $colorId, ':prob' => $data['fault_desc']
        ]);
        $jobId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO payments (job_id, amount, payment_method, payment_status) VALUES (?, 0.00, 'Cash', 'Pending')")->execute([$jobId]);
        $pdo->prepare("INSERT INTO job_status_history (job_id, status, note) VALUES (?, 'Submitted', 'Job submitted by customer')")->execute([$jobId]);

        if (!empty($data['image_path'])) {
            $pdo->prepare("INSERT INTO job_images (job_id, image_path, uploaded_by) VALUES (?, ?, ?)")->execute([$jobId, $data['image_path'], $userId]);
        }

        $pdo->commit();
        unset($_SESSION['customer_submit_data']);

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error processing request: " . $e->getMessage());
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Success | JomRepair</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
            .success-card { background: white; border: 1px solid #e2e8f0; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05); }
        </style>
    </head>
    <body class="text-slate-900 min-h-screen">
        <?php include 'navbarcustomer.php'; ?>
        <div class="flex items-center justify-center py-32 px-6">
            <div class="max-w-md w-full success-card rounded-[3rem] p-10 text-center">
                <div class="w-24 h-24 bg-blue-600 rounded-[2rem] flex items-center justify-center mx-auto mb-8 rotate-3 shadow-xl shadow-blue-200">
                    <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-slate-900 mb-2 tracking-tight">Got it!</h2>
                <p class="text-slate-500 mb-10 font-medium">Your device has been entered into our system. Our technicians will review it shortly.</p>

                <div class="bg-blue-50/50 rounded-3xl p-8 mb-10 border border-blue-100">
                    <span class="text-[11px] uppercase font-black tracking-widest text-blue-600">Reference ID</span>
                    <div class="text-5xl font-black text-slate-900 mt-2 tracking-tighter italic">#<?php echo htmlspecialchars($jobId); ?></div>
                </div>

                <div class="space-y-4">
                    <a href="customer_track.php" class="block w-full bg-slate-900 hover:bg-blue-600 text-white font-bold py-5 rounded-2xl transition-all shadow-lg hover:-translate-y-1">
                        Track Status
                    </a>
                    <a href="index.php" class="block w-full text-slate-400 hover:text-slate-900 text-sm font-bold uppercase tracking-widest py-2 transition-all">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php exit;
}

$data = $_SESSION['customer_submit_data'] ?? null;
if (!$data) { header('Location: customer_submit.php'); exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Details | JomRepair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .confirm-card { background: white; border: 1px solid #e2e8f0; }
        .data-label { color: #94a3b8; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; }
        .data-value { color: #0f172a; font-weight: 700; font-size: 1.125rem; }
    </style>
</head>
<body class="text-slate-900 antialiased min-h-screen">
    <?php include 'navbarcustomer.php'; ?>

    <div class="container mx-auto px-6 py-20">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-12">
                <span class="bg-blue-100 text-blue-600 px-4 py-1.5 rounded-full text-[11px] font-black uppercase tracking-widest">Final Step</span>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight mt-4 mb-3">Review & Confirm</h1>
                <p class="text-slate-500 font-medium">Almost there! Please check your details one last time.</p>
            </div>

            <div class="confirm-card rounded-[3rem] overflow-hidden shadow-2xl shadow-slate-200/50">
                <div class="p-10 md:p-14 space-y-10">
                    
                    <section>
                        <h4 class="flex items-center gap-3 mb-8">
                            <span class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white text-xs font-bold">1</span>
                            <span class="text-sm font-black text-slate-900 uppercase tracking-widest">Contact Details</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 ml-11">
                            <div>
                                <label class="data-label block mb-1">Name</label>
                                <p class="data-value"><?php echo htmlspecialchars($data['customer_name']); ?></p>
                            </div>
                            <div>
                                <label class="data-label block mb-1">Phone</label>
                                <p class="data-value"><?php echo htmlspecialchars($data['customer_phone']); ?></p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="data-label block mb-1">Email</label>
                                <p class="data-value"><?php echo htmlspecialchars($data['customer_email']); ?></p>
                            </div>
                        </div>
                    </section>

                    <div class="h-px bg-slate-100"></div>

                    <section>
                        <h4 class="flex items-center gap-3 mb-8">
                            <span class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white text-xs font-bold">2</span>
                            <span class="text-sm font-black text-slate-900 uppercase tracking-widest">Device Info</span>
                        </h4>
                        <div class="grid grid-cols-2 gap-8 ml-11">
                            <div>
                                <label class="data-label block mb-1">Brand & Model</label>
                                <p class="data-value">
                                    <?php
                                    $brandStmt = $pdo->prepare("SELECT brand_name FROM brands WHERE brand_id = ?");
                                    $brandStmt->execute([$data['phone_brand']]);
                                    $modStmt = $pdo->prepare("SELECT model_name FROM device_models WHERE model_id = ?");
                                    $modStmt->execute([$data['phone_model']]);
                                    echo htmlspecialchars($brandStmt->fetchColumn() . ' ' . $modStmt->fetchColumn());
                                    ?>
                                </p>
                            </div>
                            <div>
                                <label class="data-label block mb-1">Color</label>
                                <p class="data-value">
                                    <?php
                                    $colStmt = $pdo->prepare("SELECT color_name FROM colors WHERE color_id = ?");
                                    $colStmt->execute([$data['phone_color']]);
                                    echo htmlspecialchars($colStmt->fetchColumn());
                                    ?>
                                </p>
                            </div>
                        </div>
                    </section>

                    <div class="h-px bg-slate-100"></div>

                    <section class="bg-slate-50 p-8 rounded-3xl border border-slate-100 ml-11">
                        <label class="data-label block mb-3">Fault Description</label>
                        <p class="text-slate-600 leading-relaxed font-semibold italic">"<?php echo htmlspecialchars($data['fault_desc']); ?>"</p>
                    </section>

                    <?php if (!empty($data['image_path'])): ?>
                        <section class="ml-11">
                            <label class="data-label block mb-4">Attached Image</label>
                            <img src="<?php echo htmlspecialchars($data['image_path']); ?>" class="rounded-2xl border-4 border-white shadow-md w-full h-56 object-cover">
                        </section>
                    <?php endif; ?>
                </div>

                <div class="p-10 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-6">
                    <a href="customer_submit.php" class="flex-1 text-center py-5 text-sm font-black text-slate-400 hover:text-red-500 transition-all uppercase tracking-widest">
                        Edit Info
                    </a>
                    <form method="post" class="flex-[2]">
                        <button type="submit" name="confirm" value="1" class="w-full bg-blue-600 hover:bg-slate-900 text-white font-black text-sm uppercase tracking-[0.2em] py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-95">
                            Submit Repair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>