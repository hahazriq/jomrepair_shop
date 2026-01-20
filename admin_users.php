<?php
session_start();
require 'conn/config.php';

// Only admin allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$success = '';
$error = '';

// Handle Create Staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_staff'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $user_code = trim($_POST['user_code']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($user_code) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        try {
            // Check duplicates
            $chk = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $chk->execute([$email]);
            if ($chk->fetchColumn() > 0)
                throw new Exception("Email already exists.");

            $chk = $pdo->prepare("SELECT COUNT(*) FROM staff_profiles WHERE user_code = ?");
            $chk->execute([$user_code]);
            if ($chk->fetchColumn() > 0)
                throw new Exception("User Code already exists.");

            $pdo->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, role, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $role, $hash]);
            $newUserId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO staff_profiles (user_id, user_code) VALUES (?, ?)");
            $stmt->execute([$newUserId, $user_code]);

            $pdo->commit();
            $success = "Staff member created successfully!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

// Handle Update Staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_staff'])) {
    $userId = (int) $_POST['user_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $user_code = trim($_POST['user_code']);
    $password = $_POST['password']; // optional
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($name) || empty($email) || empty($user_code)) {
        $error = 'Name, Email and User Code are required.';
    } else {
        try {
            // Check duplicates (excluding self)
            $chk = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND user_id != ?");
            $chk->execute([$email, $userId]);
            if ($chk->fetchColumn() > 0)
                throw new Exception("Email already used by another user.");

            $chk = $pdo->prepare("SELECT COUNT(*) FROM staff_profiles WHERE user_code = ? AND user_id != ?");
            $chk->execute([$user_code, $userId]);
            if ($chk->fetchColumn() > 0)
                throw new Exception("User Code already used by another staff.");

            $pdo->beginTransaction();

            // Update Users
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, password = ? WHERE user_id = ?");
                $stmt->execute([$name, $email, $role, $hash, $userId]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE user_id = ?");
                $stmt->execute([$name, $email, $role, $userId]);
            }

            // Update Staff Profile
            $stmt = $pdo->prepare("UPDATE staff_profiles SET user_code = ?, is_active = ? WHERE user_id = ?");
            $stmt->execute([$user_code, $is_active, $userId]);

            $pdo->commit();
            $success = "Staff information updated successfully!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

// Fetch Staff
$sql = "SELECT u.user_id, u.name, u.email, u.role, sp.user_code, sp.is_active 
        FROM users u 
        JOIN staff_profiles sp ON u.user_id = sp.user_id 
        ORDER BY u.role, u.name";
$staff = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management | JomRepair Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-900 min-h-screen flex">

    <?php $activePage = 'users';
    include 'navbaradmin.php'; ?>

    <main class="flex-1 md:ml-64 p-8 pt-24 md:pt-8 w-full">
        <div class="max-w-6xl mx-auto">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Staff Management</h1>
                    <p class="text-slate-500 mt-2 font-medium">Create and manage access for your team members.</p>
                </div>
                <button onclick="document.getElementById('createModal').classList.remove('hidden')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-blue-200 transition-all active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Staff
                </button>
            </div>

            <?php if ($success): ?>
                <div
                    class="mb-6 bg-emerald-50 text-emerald-800 px-4 py-3 rounded-xl border border-emerald-100 font-bold flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div
                    class="mb-6 bg-red-50 text-red-800 px-4 py-3 rounded-xl border border-red-100 font-bold flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-widest">User Code
                            </th>
                            <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-widest">Name /
                                Email</th>
                            <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-widest">Role</th>
                            <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">
                                Status</th>
                            <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($staff as $s): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-5">
                                    <span class="font-mono font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded text-xs">
                                        <?php echo htmlspecialchars($s['user_code']); ?>
                                    </span>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-900"><?php echo htmlspecialchars($s['name']); ?></div>
                                    <div class="text-xs text-slate-500 font-medium">
                                        <?php echo htmlspecialchars($s['email']); ?></div>
                                </td>
                                <td class="px-8 py-5">
                                    <?php
                                    $roleColors = [
                                        'admin' => 'bg-purple-100 text-purple-700',
                                        'checker' => 'bg-sky-100 text-sky-700',
                                        'repairer' => 'bg-indigo-100 text-indigo-700'
                                    ];
                                    $badge = $roleColors[$s['role']] ?? 'bg-gray-100 text-gray-700';
                                    ?>
                                    <span
                                        class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider <?php echo $badge; ?>">
                                        <?php echo htmlspecialchars($s['role']); ?>
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <?php if ($s['is_active']): ?>
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wide border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                        </span>
                                    <?php else: ?>
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-bold uppercase tracking-wide">
                                            Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <button onclick='openEditModal(<?php echo json_encode($s); ?>)'
                                        class="text-slate-400 hover:text-blue-600 font-bold text-xs uppercase tracking-wider flex items-center justify-end gap-1 ml-auto transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <!-- Create Modal -->
    <div id="createModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
                onclick="document.getElementById('createModal').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form method="post" class="p-8">
                    <input type="hidden" name="create_staff" value="1">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-slate-900">Create New Staff</h3>
                        <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')"
                            class="text-slate-400 hover:text-slate-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-5">
                        <section>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Role
                                Assignment</label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="admin" class="peer sr-only">
                                    <div
                                        class="text-center py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 peer-checked:bg-purple-50 peer-checked:border-purple-200 peer-checked:text-purple-700 transition-all">
                                        Admin</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="checker" class="peer sr-only" required>
                                    <div
                                        class="text-center py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 peer-checked:bg-sky-50 peer-checked:border-sky-200 peer-checked:text-sky-700 transition-all">
                                        Checker</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="repairer" class="peer sr-only" required>
                                    <div
                                        class="text-center py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 peer-checked:bg-indigo-50 peer-checked:border-indigo-200 peer-checked:text-indigo-700 transition-all">
                                        Repairer</div>
                                </label>
                            </div>
                        </section>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">User
                                    Code</label>
                                <input type="text" name="user_code" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                    placeholder="e.g. A005">
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Password</label>
                                <input type="text" name="password" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                    placeholder="SecurePass123">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Full
                                Name</label>
                            <input type="text" name="name" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Staff Name">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email
                                Address</label>
                            <input type="email" name="email" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="staff@jomrepair.com">
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-100 flex gap-4">
                        <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')"
                            class="flex-1 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all uppercase tracking-wide">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all uppercase tracking-wide">
                            Create Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
                onclick="document.getElementById('editModal').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form method="post" class="p-8">
                    <input type="hidden" name="update_staff" value="1">
                    <input type="hidden" name="user_id" id="edit_user_id">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-slate-900">Edit Staff</h3>
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" id="edit_is_active" class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500">
                                </div>
                                <span class="ml-2 text-xs font-bold text-slate-500 uppercase">Active</span>
                            </label>
                            <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
                                class="text-slate-400 hover:text-slate-600 ml-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <section>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Role
                                Assignment</label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="admin" id="role_admin" class="peer sr-only">
                                    <div
                                        class="text-center py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 peer-checked:bg-purple-50 peer-checked:border-purple-200 peer-checked:text-purple-700 transition-all">
                                        Admin</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="checker" id="role_checker"
                                        class="peer sr-only">
                                    <div
                                        class="text-center py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 peer-checked:bg-sky-50 peer-checked:border-sky-200 peer-checked:text-sky-700 transition-all">
                                        Checker</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="repairer" id="role_repairer"
                                        class="peer sr-only">
                                    <div
                                        class="text-center py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 peer-checked:bg-indigo-50 peer-checked:border-indigo-200 peer-checked:text-indigo-700 transition-all">
                                        Repairer</div>
                                </label>
                            </div>
                        </section>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">User
                                    Code</label>
                                <input type="text" name="user_code" id="edit_user_code" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                    placeholder="e.g. A005">
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Password
                                    <span class="text-slate-300 font-normal lowercase">(optional)</span></label>
                                <input type="text" name="password"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                    placeholder="New Password">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Full
                                Name</label>
                            <input type="text" name="name" id="edit_name" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Staff Name">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email
                                Address</label>
                            <input type="email" name="email" id="edit_email" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="staff@jomrepair.com">
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-100 flex gap-4">
                        <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
                            class="flex-1 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all uppercase tracking-wide">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all uppercase tracking-wide">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(user) {
            document.getElementById('edit_user_id').value = user.user_id;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_user_code').value = user.user_code;

            // Set Role
            if (user.role === 'admin') document.getElementById('role_admin').checked = true;
            if (user.role === 'checker') document.getElementById('role_checker').checked = true;
            if (user.role === 'repairer') document.getElementById('role_repairer').checked = true;

            // Set Active Status
            document.getElementById('edit_is_active').checked = user.is_active == 1;

            document.getElementById('editModal').classList.remove('hidden');
        }
    </script>

</body>

</html>