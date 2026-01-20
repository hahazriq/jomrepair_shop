<?php
session_start();
require 'conn/config.php';

// Only admin access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$message = '';
$error = '';

// --- Business Logic ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_color'])) {
        $colorName = trim($_POST['color_name']);
        if ($colorName !== '') {
            $check = $pdo->prepare("SELECT COUNT(*) FROM colors WHERE color_name = ?");
            $check->execute([$colorName]);
            if ($check->fetchColumn() > 0) {
                $error = 'Color already exists.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO colors (color_name) VALUES (?)");
                if ($stmt->execute([$colorName])) {
                    $message = 'Color added successfully.';
                } else {
                    $error = 'Failed to add color.';
                }
            }
        } else {
            $error = 'Color name cannot be empty.';
        }
    } elseif (isset($_POST['delete_color'])) {
        $colorId = (int)$_POST['color_id'];
        $stmt = $pdo->prepare("DELETE FROM colors WHERE color_id = ?");
        if ($stmt->execute([$colorId])) {
            $message = 'Color deleted successfully.';
        } else {
            $error = 'Failed to delete color.';
        }
    } elseif (isset($_POST['update_color'])) {
        $colorId = (int)$_POST['color_id'];
        $colorName = trim($_POST['color_name']);
        if ($colorName !== '') {
             $check = $pdo->prepare("SELECT COUNT(*) FROM colors WHERE color_name = ? AND color_id != ?");
             $check->execute([$colorName, $colorId]);
             if ($check->fetchColumn() > 0) {
                 $error = 'Color name already used by another entry.';
             } else {
                 $stmt = $pdo->prepare("UPDATE colors SET color_name = ? WHERE color_id = ?");
                 if ($stmt->execute([$colorName, $colorId])) {
                     $message = 'Color updated successfully.';
                 } else {
                     $error = 'Failed to update color.';
                 }
             }
        } else {
            $error = 'Invalid data for update.';
        }
    }
}

// Fetch sorted colors
$colors = $pdo->query("SELECT * FROM colors ORDER BY color_name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Colors | Admin JomRepairShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
        }
        .admin-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .admin-input {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
        }
        .admin-input:focus {
            border-color: #2563eb;
            outline: none;
        }
        /* Style for the color swatch */
        .swatch-box {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 2px solid #e2e8f0;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="text-slate-800">
    <?php include 'navbaradmin.php'; ?>

    <div class="md:pl-64 min-h-screen">
        <header class="border-b border-slate-200 bg-white sticky top-0 z-20">
            <div class="flex items-center justify-between px-8 py-5">
                <div>
                    <p class="text-[10px] uppercase tracking-widest text-blue-600 font-bold">Inventory Settings</p>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manage Device Colors</h1>
                </div>
            </div>
        </header>

        <main class="p-8">
            <div class="grid lg:grid-cols-12 gap-8 items-start">
                <aside class="lg:col-span-4">
                    <div class="admin-card rounded-xl p-6 shadow-sm">
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-widest mb-6 pb-2 border-b border-slate-100">Add New Color</h2>
                        
                        <form method="post" class="space-y-5">
                            <input type="hidden" name="add_color" value="1">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-2">Color Name</label>
                                <input type="text" name="color_name" required placeholder="e.g. Red, Midnight Blue, #000000"
                                    class="w-full admin-input rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-100 transition-all">
                                <p class="mt-2 text-[10px] text-slate-400 font-medium italic">* Enter a standard name or Hex code.</p>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-3.5 rounded-lg shadow-md transition-all uppercase tracking-wide">
                                Create Entry
                            </button>
                        </form>
                    </div>
                </aside>

                <section class="lg:col-span-8">
                    <div class="admin-card rounded-xl overflow-hidden shadow-sm">
                        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-widest">Available Colors</h2>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-white text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                                    <tr>
                                        <th class="px-6 py-4">Visual Swatch</th>
                                        <th class="px-6 py-4">Color Name</th>
                                        <th class="px-6 py-4 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($colors as $c): 
                                        // Clean up the color name for CSS (replace spaces for standard colors)
                                        $cssColor = htmlspecialchars($c['color_name']);
                                    ?>
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <div class="swatch-box" style="background-color: <?php echo $cssColor; ?>;"></div>
                                            </td>
                                            <td class="px-6 py-4 text-slate-900 font-semibold">
                                                <?php echo htmlspecialchars($c['color_name']); ?>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button onclick="openEditModal(<?php echo $c['color_id']; ?>, '<?php echo addslashes($c['color_name']); ?>')"
                                                       class="text-[10px] font-bold uppercase text-blue-600 hover:text-white hover:bg-blue-600 px-4 py-2 rounded-md border border-blue-200 transition-all">
                                                        Edit
                                                    </button>
                                                    <form method="post" onsubmit="return confirm('Delete this color?');" class="inline">
                                                        <input type="hidden" name="color_id" value="<?php echo $c['color_id']; ?>">
                                                        <input type="hidden" name="delete_color" value="1">
                                                        <button type="submit" class="text-[10px] font-bold uppercase text-rose-600 hover:text-white hover:bg-rose-600 px-4 py-2 rounded-md border border-rose-200 transition-all">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div id="editModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md p-6">
            <div class="admin-card rounded-2xl shadow-2xl p-8 border-none">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest mb-8">Update Color Name</h3>
                <form method="post" class="space-y-6">
                    <input type="hidden" name="update_color" value="1">
                    <input type="hidden" name="color_id" id="edit_color_id">
                    <input type="text" name="color_name" id="edit_color_name" required class="w-full admin-input rounded-lg px-4 py-3 text-sm focus:ring-4 focus:ring-blue-50 transition-all">
                    <div class="flex gap-3">
                        <button type="button" onclick="closeEditModal()" class="flex-1 text-slate-500 font-bold text-xs uppercase">Cancel</button>
                        <button type="submit" class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-3.5 rounded-lg">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(id, name) {
            document.getElementById('edit_color_id').value = id;
            document.getElementById('edit_color_name').value = name;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
</html>