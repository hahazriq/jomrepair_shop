<?php
require 'conn/config.php';
$catStmt = $pdo->query("SELECT * FROM device_categories ORDER BY category_name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
$colors = $pdo->query("SELECT * FROM colors ORDER BY color_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" class="bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Repair Request | JomRepair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .form-card {
            background: white;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
            border-color: #cbd5e1;
        }

        .input-style {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .input-style:focus {
            background-color: white;
            border-color: #06b6d4;
            /* cyan-500 */
            box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.1);
            /* cyan-500/10 */
            outline: none;
        }

        .step-number {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .custom-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 1rem center;
            background-repeat: no-repeat;
            background-size: 1.2em 1.2em;
        }
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen pb-24 selection:bg-cyan-500 selection:text-white">

    <?php include 'navbarcustomer.php'; ?>

    <div class="absolute top-0 left-0 w-full h-[500px] bg-slate-900 -z-10 overflow-hidden">
        <div
            class="absolute top-0 right-0 w-[500px] h-[500px] bg-cyan-600/20 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-3xl -translate-x-1/2 translate-y-1/2">
        </div>
    </div>

    <div class="container mx-auto px-6 pt-32">
        <div class="max-w-4xl mx-auto text-center mb-16">
            <span
                class="inline-block px-3 py-1 mb-6 text-[10px] font-bold uppercase tracking-[0.2em] text-cyan-400 bg-slate-800 border border-slate-700 rounded-full">
                New Service Ticket
            </span>
            <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight mb-6">
                Repair Intake <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Form</span>
            </h1>
            <p class="text-slate-400 text-lg max-w-xl mx-auto leading-relaxed">Initate a professional diagnostic session
                for your device. Our engineers are ready to assist.</p>
        </div>

        <div class="max-w-3xl mx-auto">
            <form action="customer_submit_confirm.php" method="post" enctype="multipart/form-data" class="space-y-8">

                <div class="form-card rounded-2xl p-8 md:p-10">
                    <div class="flex items-center gap-5 mb-8 border-b border-slate-100 pb-6">
                        <div
                            class="step-number w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold shadow-lg shadow-slate-200">
                            01</div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">User Identification</h2>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Required for Ticket
                                Allocation</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Full
                                Name</label>
                            <input type="text" name="customer_name" required
                                class="input-style w-full rounded-xl px-4 py-3 text-slate-900 font-semibold text-sm placeholder:text-slate-400"
                                placeholder="e.g. Ahmad Ali">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Email
                                Channel</label>
                            <input type="email" name="customer_email" required
                                class="input-style w-full rounded-xl px-4 py-3 text-slate-900 font-semibold text-sm placeholder:text-slate-400"
                                placeholder="e.g. ali@example.com">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Contact
                                Number (WhatsApp)</label>
                            <input type="text" name="customer_phone" required
                                class="input-style w-full rounded-xl px-4 py-3 text-slate-900 font-semibold text-sm placeholder:text-slate-400"
                                placeholder="+60 1x-xxx xxxx">
                        </div>
                    </div>
                </div>

                <div class="form-card rounded-2xl p-8 md:p-10">
                    <div class="flex items-center gap-5 mb-8 border-b border-slate-100 pb-6">
                        <div
                            class="step-number w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold shadow-lg shadow-slate-200">
                            02</div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Device Specification</h2>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Hardware
                                Identification</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2 space-y-2">
                            <label
                                class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Category</label>
                            <select id="category_id" name="category_id" required
                                class="input-style custom-select w-full rounded-xl px-4 py-3 text-slate-900 font-bold text-sm appearance-none cursor-pointer">
                                <option value="" selected disabled>Select Device Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['category_id']; ?>">
                                        <?= htmlspecialchars($cat['category_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Brand</label>
                            <select id="phone_brand" name="phone_brand" required
                                class="input-style custom-select w-full rounded-xl px-4 py-3 text-slate-900 font-bold text-sm appearance-none cursor-pointer disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="" selected disabled>Waiting for Category...</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Color
                                Variant</label>
                            <select name="phone_color" required
                                class="input-style custom-select w-full rounded-xl px-4 py-3 text-slate-900 font-bold text-sm appearance-none cursor-pointer">
                                <option value="" selected disabled>Select Housing Color</option>
                                <?php foreach ($colors as $color): ?>
                                    <option value="<?= $color['color_id']; ?>">
                                        <?= htmlspecialchars($color['color_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Model
                                ID</label>
                            <select id="phone_model" name="phone_model" required
                                class="input-style custom-select w-full rounded-xl px-4 py-3 text-slate-900 font-bold text-sm appearance-none cursor-pointer disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="" selected disabled>Waiting for Brand...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-card rounded-2xl p-8 md:p-10 border-cyan-100">
                    <div class="flex items-center gap-5 mb-8 border-b border-slate-100 pb-6">
                        <div
                            class="step-number w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold shadow-lg shadow-slate-200">
                            03</div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Diagnostic Data</h2>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Issue Reporting</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Symptoms
                                Description</label>
                            <textarea name="fault_desc" rows="5" required
                                class="input-style w-full rounded-xl px-4 py-3 text-slate-900 font-medium text-sm placeholder:text-slate-400 resize-none"
                                placeholder="Describe the fault or damage in detail..."></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Visual
                                Evidence (Optional)</label>
                            <label class="relative group block">
                                <input type="file" id="photo" name="photo" accept="image/*" class="hidden">
                                <div
                                    class="bg-slate-50 border border-dashed border-slate-300 rounded-xl p-8 flex flex-col items-center justify-center text-slate-400 group-hover:border-cyan-400 group-hover:bg-cyan-50/30 transition-all cursor-pointer">
                                    <div
                                        class="w-12 h-12 rounded-full bg-white shadow-sm border border-slate-100 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" stroke-width="2">
                                            <path
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wide" id="file-label">
                                        Upload Device Photo</p>
                                    <p class="text-[10px] mt-1 font-medium text-slate-400">Supported: JPEG, PNG (Max
                                        5MB)</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center pt-8">
                    <button type="submit"
                        class="w-full md:w-auto px-12 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-sm uppercase tracking-[0.15em] py-4 rounded-xl shadow-lg shadow-cyan-900/20 transition-all hover:-translate-y-0.5 active:scale-95">
                        Initialize Ticket
                    </button>
                    <p
                        class="mt-6 flex items-center gap-2 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        Engineering Team Online
                    </p>
                </div>

            </form>
        </div>
    </div>

    <script>
        // Same logic as your provided code, just kept for backend connectivity
        const fileInput = document.getElementById('photo');
        const fileLabel = document.getElementById('file-label');
        fileInput.addEventListener('change', e => {
            if (e.target.files.length > 0) {
                fileLabel.innerText = "Selected: " + e.target.files[0].name;
                fileLabel.classList.add('text-cyan-600');
            }
        });

        const categorySelect = document.getElementById('category_id');
        const brandSelect = document.getElementById('phone_brand');
        const modelSelect = document.getElementById('phone_model');

        categorySelect.addEventListener('change', function () {
            brandSelect.innerHTML = '<option value="" selected disabled>Fetching...</option>';
            brandSelect.disabled = true;
            fetch(`get_brands.php?category_id=${this.value}`)
                .then(r => r.json())
                .then(data => {
                    brandSelect.innerHTML = '<option value="" selected disabled>Select Brand</option>';
                    brandSelect.disabled = false;
                    data.forEach(b => {
                        const opt = document.createElement('option');
                        opt.value = b.brand_id;
                        opt.textContent = b.brand_name;
                        brandSelect.appendChild(opt);
                    });
                });
        });

        brandSelect.addEventListener('change', function () {
            modelSelect.innerHTML = '<option value="" selected disabled>Fetching...</option>';
            modelSelect.disabled = true;
            fetch(`get_models.php?brand_id=${this.value}`)
                .then(r => r.json())
                .then(data => {
                    modelSelect.innerHTML = '<option value="" selected disabled>Select Model</option>';
                    modelSelect.disabled = false;
                    data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.model_id;
                        opt.textContent = m.model_name;
                        modelSelect.appendChild(opt);
                    });
                });
        });
    </script>
</body>

</html>