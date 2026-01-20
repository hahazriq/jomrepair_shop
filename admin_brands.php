<?php
session_start();
require 'conn/config.php';

// Only admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

$message = '';
$error = '';

// Handle POST Requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Handle Unified Add Action
  if (isset($_POST['add_unified_action'])) {
    $actionType = $_POST['action_type']; // 'new_brand' or 'existing_brand'
    $catId = (int) $_POST['category_id'];

    $pdo->beginTransaction();
    try {
      $brandId = 0;

      // 1. Determine Brand ID
      if ($actionType === 'new_brand') {
        $brandName = trim($_POST['brand_name']);
        if ($catId > 0 && $brandName !== '') {
          // Check existence
          $check = $pdo->prepare("SELECT COUNT(*) FROM brands WHERE category_id = ? AND brand_name = ?");
          $check->execute([$catId, $brandName]);
          if ($check->fetchColumn() > 0) {
            throw new Exception("Brand '$brandName' already exists in this category.");
          }

          $stmt = $pdo->prepare("INSERT INTO brands (category_id, brand_name) VALUES (?, ?)");
          $stmt->execute([$catId, $brandName]);
          $brandId = $pdo->lastInsertId();
          $message = "Brand '$brandName'";
        } else {
          throw new Exception("Category and Brand Name are required.");
        }
      } elseif ($actionType === 'existing_brand') {
        $brandId = (int) $_POST['existing_brand_id'];
        if ($brandId <= 0)
          throw new Exception("Please select an existing brand.");
        $message = "Brand updated";
      }

      // 2. Add Models
      $addedModels = 0;
      if (isset($_POST['new_models_list']) && !empty(trim($_POST['new_models_list']))) {
        // Splitting by newlines
        $models = preg_split('/\r\n|\r|\n/', trim($_POST['new_models_list']));
        $insModel = $pdo->prepare("INSERT INTO device_models (brand_id, model_name) VALUES (?, ?)");

        foreach ($models as $mName) {
          $mName = trim($mName);
          if ($mName !== '') {
            // Check duplicate model for this brand
            $chkM = $pdo->prepare("SELECT COUNT(*) FROM device_models WHERE brand_id = ? AND model_name = ?");
            $chkM->execute([$brandId, $mName]);
            if ($chkM->fetchColumn() == 0) {
              $insModel->execute([$brandId, $mName]);
              $addedModels++;
            }
          }
        }
      }

      $pdo->commit();
      $message .= " and $addedModels model(s) added successfully.";

    } catch (Exception $e) {
      if ($pdo->inTransaction()) {
        $pdo->rollBack();
      }
      $error = $e->getMessage();
    }

  } elseif (isset($_POST['delete_brand'])) {
    $brandId = (int) $_POST['brand_id'];

    try {
      // Check if brand has models
      $checkModels = $pdo->prepare("SELECT COUNT(*) FROM device_models WHERE brand_id = ?");
      $checkModels->execute([$brandId]);
      $modelCount = $checkModels->fetchColumn();

      if ($modelCount > 0) {
        // Check if any of these models are used in jobs
        $checkJobs = $pdo->prepare("
                    SELECT COUNT(*) FROM jobs j 
                    INNER JOIN device_models dm ON j.model_id = dm.model_id 
                    WHERE dm.brand_id = ?
                ");
        $checkJobs->execute([$brandId]);
        $jobCount = $checkJobs->fetchColumn();

        if ($jobCount > 0) {
          $error = "Cannot delete brand: It has {$modelCount} model(s) with {$jobCount} active job(s). Please reassign or delete those jobs first.";
        } else {
          // No jobs using the models, safe to delete models and brand
          $pdo->beginTransaction();
          $deleteModels = $pdo->prepare("DELETE FROM device_models WHERE brand_id = ?");
          $deleteModels->execute([$brandId]);
          $deleteBrand = $pdo->prepare("DELETE FROM brands WHERE brand_id = ?");
          $deleteBrand->execute([$brandId]);
          $pdo->commit();
          $message = "Brand and {$modelCount} associated model(s) deleted successfully.";
        }
      } else {
        // No models, safe to delete brand directly
        $stmt = $pdo->prepare("DELETE FROM brands WHERE brand_id = ?");
        if ($stmt->execute([$brandId])) {
          $message = 'Brand deleted successfully.';
        } else {
          $error = 'Failed to delete brand.';
        }
      }
    } catch (PDOException $e) {
      if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
      }
      $error = 'Database error: Cannot delete brand due to existing references.';
    }
  } elseif (isset($_POST['update_brand'])) {
    $brandId = (int) $_POST['brand_id'];
    $catId = (int) $_POST['category_id'];
    $brandName = trim($_POST['brand_name']);

    if ($catId > 0 && $brandName !== '') {
      try {
        $pdo->beginTransaction();

        // 1. Update Brand Info
        $stmt = $pdo->prepare("UPDATE brands SET category_id = ?, brand_name = ? WHERE brand_id = ?");
        $stmt->execute([$catId, $brandName, $brandId]);

        // 2. Update Existing Models
        if (isset($_POST['models']) && is_array($_POST['models'])) {
          $updModel = $pdo->prepare("UPDATE device_models SET model_name = ? WHERE model_id = ? AND brand_id = ?");
          foreach ($_POST['models'] as $mId => $mName) {
            $mName = trim($mName);
            if ($mName !== '') {
              $updModel->execute([$mName, $mId, $brandId]);
            }
          }
        }

        // 3. Add New Models
        if (isset($_POST['new_models']) && is_array($_POST['new_models'])) {
          $insModel = $pdo->prepare("INSERT INTO device_models (brand_id, model_name) VALUES (?, ?)");
          foreach ($_POST['new_models'] as $nmName) {
            $nmName = trim($nmName);
            if ($nmName !== '') {
              $insModel->execute([$brandId, $nmName]);
            }
          }
        }

        // 4. Delete Models
        if (isset($_POST['delete_model_ids']) && is_array($_POST['delete_model_ids'])) {
          // Check for usage before deleting to avoid SQL errors or partial deletes
          $checkUsage = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE model_id = ?");
          $delModel = $pdo->prepare("DELETE FROM device_models WHERE model_id = ? AND brand_id = ?");

          foreach ($_POST['delete_model_ids'] as $delId) {
            $checkUsage->execute([$delId]);
            if ($checkUsage->fetchColumn() == 0) {
              $delModel->execute([$delId, $brandId]);
            }
            // If used, we silently skip (or could accumulate warnings, but keeping it simple for now)
          }
        }

        $pdo->commit();
        $message = 'Brand and associated models updated successfully.';
      } catch (Exception $e) {
        if ($pdo->inTransaction()) {
          $pdo->rollBack();
        }
        $error = 'Failed to update: ' . $e->getMessage();
      }
    } else {
      $error = 'Invalid data for update.';
    }
  } elseif (isset($_POST['add_category'])) {
    $catName = trim($_POST['category_name']);
    if ($catName !== '') {
      $checkCat = $pdo->prepare("SELECT COUNT(*) FROM device_categories WHERE category_name = ?");
      $checkCat->execute([$catName]);
      if ($checkCat->fetchColumn() > 0) {
        $error = 'Category already exists.';
      } else {
        $stmtCat = $pdo->prepare("INSERT INTO device_categories (category_name) VALUES (?)");
        if ($stmtCat->execute([$catName])) {
          $message = 'Category added successfully.';
        } else {
          $error = 'Failed to add category.';
        }
      }
    } else {
      $error = 'Category name cannot be empty.';
    }
  } elseif (isset($_POST['delete_category'])) {
    $catId = (int) $_POST['category_id'];
    if ($catId > 0) {
      try {
        $pdo->beginTransaction();
        $stmtBrands = $pdo->prepare("SELECT brand_id FROM brands WHERE category_id = ?");
        $stmtBrands->execute([$catId]);
        $brandIds = $stmtBrands->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($brandIds)) {
          $placeholders = str_repeat('?,', count($brandIds) - 1) . '?';
          $stmtDelModels = $pdo->prepare("DELETE FROM device_models WHERE brand_id IN ($placeholders)");
          $stmtDelModels->execute($brandIds);
        }
        $stmtDelBrands = $pdo->prepare("DELETE FROM brands WHERE category_id = ?");
        $stmtDelBrands->execute([$catId]);
        $stmtDelCat = $pdo->prepare("DELETE FROM device_categories WHERE category_id = ?");
        $stmtDelCat->execute([$catId]);

        $pdo->commit();
        $message = 'Category and all associated data deleted.';
      } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Failed to delete category: ' . $e->getMessage();
      }
    }
  }
}

// Fetch Data
$cats = $pdo->query("SELECT * FROM device_categories ORDER BY category_name")->fetchAll(PDO::FETCH_ASSOC);
$brandsQuery = "SELECT b.brand_id, b.brand_name, c.category_name, c.category_id FROM brands b JOIN device_categories c ON b.category_id = c.category_id ORDER BY c.category_name, b.brand_name";
$allBrands = $pdo->query($brandsQuery)->fetchAll(PDO::FETCH_ASSOC);
$models = $pdo->query("SELECT * FROM device_models ORDER BY model_name")->fetchAll(PDO::FETCH_ASSOC);
$modelsByBrand = [];
foreach ($models as $m) {
  $modelsByBrand[$m['brand_id']][] = $m;
}

$activePage = 'brands';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Manage Brands | JomRepair</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f8fafc;
      color: #1e293b;
    }

    .glass-nav {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid #e2e8f0;
    }

    .card-modern {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 1rem;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .input-field {
      width: 100%;
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      outline: none;
      transition: all 0.2s;
    }

    .input-field:focus {
      border-color: #3b82f6;
      background: #fff;
      ring: 2px;
      ring-color: #3b82f6;
    }
  </style>
</head>

<body>
  <?php include 'navbaradmin.php'; ?>

  <div class="md:pl-64 min-h-screen">
    <div class="fixed inset-x-0 top-0 z-30 hidden md:block md:pl-64 glass-nav">
      <div class="flex items-center justify-between px-8 py-4">
        <div>
          <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-600 leading-none mb-1">ADMIN •
            SETTINGS</p>
          <h1 class="text-xl font-bold text-slate-900">Manage Inventory</h1>
        </div>
        <div class="text-right">
          <p class="text-xs text-slate-400">Logged in as <span
              class="font-bold text-slate-900"><?php echo htmlspecialchars($_SESSION['name']); ?></span></p>
        </div>
      </div>
    </div>

    <main class="pt-24 px-8 pb-12">
      <?php if ($message): ?>
        <div
          class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span> <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div
          class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-bold flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-rose-500"></span> <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1 space-y-6">

          <section class="card-modern p-6">
            <h2 class="text-sm font-black uppercase tracking-widest text-slate-700 mb-4">Add Category</h2>
            <form method="post" class="space-y-4">
              <input type="hidden" name="add_category" value="1">
              <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Category Name</label>
                <input type="text" name="category_name" required placeholder="e.g. Phone, Tablet" class="input-field">
              </div>
              <button type="submit"
                class="w-full py-3 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition-colors">Add
                Category</button>
            </form>
          </section>

          <section class="card-modern p-6">
            <h2 class="text-sm font-black uppercase tracking-widest text-slate-700 mb-4">Quick Actions</h2>

            <!-- Tabs -->
            <div class="flex p-1 bg-slate-100 rounded-xl mb-6">
              <button type="button" onclick="switchAction('new')" id="tab_new"
                class="flex-1 py-2 text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all bg-white text-blue-600 shadow-sm">New
                Brand</button>
              <button type="button" onclick="switchAction('existing')" id="tab_existing"
                class="flex-1 py-2 text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all text-slate-500 hover:text-slate-700">Add
                Models</button>
            </div>

            <form method="post" class="space-y-4">
              <input type="hidden" name="add_unified_action" value="1">
              <input type="hidden" name="action_type" id="action_type" value="new_brand">

              <!-- Common: Category -->
              <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Category</label>
                <select name="category_id" id="quick_category_id" required class="input-field">
                  <option value="">Select Category</option>
                  <?php foreach ($cats as $cat): ?>
                    <option value="<?php echo $cat['category_id']; ?>">
                      <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- New Brand Sections -->
              <div id="section_new_brand">
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Brand Name</label>
                <input type="text" name="brand_name" placeholder="e.g. Samsung" class="input-field">
              </div>

              <!-- Existing Brand Section -->
              <div id="section_existing_brand" class="hidden">
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Select Brand</label>
                <select name="existing_brand_id" id="quick_brand_id" class="input-field disabled:opacity-50" disabled>
                  <option value="">Select Category First</option>
                </select>
              </div>

              <!-- Common: Add Models -->
              <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Add Models <span
                    class="text-slate-300 font-normal normal-case">(One per line)</span></label>
                <textarea name="new_models_list" rows="4"
                  placeholder="iPhone 15&#10;iPhone 15 Pro&#10;iPhone 15 Pro Max" class="input-field"></textarea>
              </div>

              <button type="submit"
                class="w-full py-3 bg-blue-600 text-white text-xs font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
                Submit Action
              </button>
            </form>
          </section>

          <script>
            function switchAction(type) {
              const tabNew = document.getElementById('tab_new');
              const tabExist = document.getElementById('tab_existing');
              const secNew = document.getElementById('section_new_brand');
              const secExist = document.getElementById('section_existing_brand');
              const actionInput = document.getElementById('action_type');

              if (type === 'new') {
                // UI styling
                tabNew.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
                tabNew.classList.remove('text-slate-500');
                tabExist.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
                tabExist.classList.add('text-slate-500');

                // Logic
                secNew.classList.remove('hidden');
                secExist.classList.add('hidden');
                actionInput.value = 'new_brand';
              } else {
                // UI styling
                tabExist.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
                tabExist.classList.remove('text-slate-500');
                tabNew.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
                tabNew.classList.add('text-slate-500');

                // Logic
                secExist.classList.remove('hidden');
                secNew.classList.add('hidden');
                actionInput.value = 'existing_brand';
              }
            }

            // Dynamic Brand Filter for Quick Action
            document.getElementById('quick_category_id').addEventListener('change', function () {
              const catId = this.value;
              const brandSelect = document.getElementById('quick_brand_id');

              // Always reset brand select
              brandSelect.innerHTML = '<option value="">Select Category First</option>';
              brandSelect.disabled = true;

              if (catId) {
                brandSelect.innerHTML = '<option value="">Loading...</option>';
                fetch(`get_brands.php?category_id=${catId}`)
                  .then(res => res.json())
                  .then(data => {
                    brandSelect.disabled = false;
                    brandSelect.innerHTML = '<option value="">Select Brand</option>';
                    data.forEach(brand => {
                      const opt = document.createElement('option');
                      opt.value = brand.brand_id;
                      opt.textContent = brand.brand_name;
                      brandSelect.appendChild(opt);
                    });
                  })
                  .catch(() => {
                    brandSelect.innerHTML = '<option value="">Error loading</option>';
                  });
              }
            });
          </script>
        </div>

        <div class="lg:col-span-2">
          <section class="card-modern overflow-hidden bg-white">
            <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
              <h2 class="text-xs font-black uppercase tracking-widest text-slate-700">List of Brands Category</h2>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left">
                <thead class="bg-slate-50/50">
                  <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Brand & Category</th>
                    <th class="px-6 py-4">Associated Models</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <?php
                  $brandsByCat = [];
                  foreach ($allBrands as $b) {
                    $brandsByCat[$b['category_id']][] = $b;
                  }
                  foreach ($cats as $cat):
                    $catId = $cat['category_id'];
                    $catBrands = $brandsByCat[$catId] ?? [];
                    ?>
                    <tr class="bg-slate-50/50">
                      <td colspan="3" class="px-6 py-3">
                        <div class="flex items-center justify-between">
                          <span
                            class="text-[10px] font-black uppercase tracking-widest text-blue-600"><?php echo htmlspecialchars($cat['category_name']); ?></span>
                          <form method="post"
                            onsubmit="return confirm('⚠️ Delete Entire Category? This deletes all associated brands and models!');">
                            <input type="hidden" name="category_id" value="<?php echo $catId; ?>">
                            <input type="hidden" name="delete_category" value="1">
                            <button type="submit" class="text-[10px] font-bold text-rose-500 hover:underline">Delete
                              Category</button>
                          </form>
                        </div>
                      </td>
                    </tr>

                    <?php if (!empty($catBrands)):
                      foreach ($catBrands as $b): ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                          <td class="px-6 py-4">
                            <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($b['brand_name']); ?></p>
                          </td>
                          <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                              <?php
                              $myModels = $modelsByBrand[$b['brand_id']] ?? [];
                              if (count($myModels) > 0):
                                foreach ($myModels as $m): ?>
                                  <span
                                    class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium border border-slate-200"><?php echo htmlspecialchars($m['model_name']); ?></span>
                                <?php endforeach;
                              else:
                                echo '<span class="text-slate-300 text-[10px] italic">No models</span>';
                              endif;
                              ?>
                            </div>
                          </td>
                          <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                              <button
                                onclick="openEditModal(<?php echo $b['brand_id']; ?>, '<?php echo addslashes($b['brand_name']); ?>', <?php echo $b['category_id']; ?>)"
                                class="px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600 rounded border border-blue-100 hover:bg-blue-600 hover:text-white">Edit</button>
                              <form method="post" onsubmit="return confirm('Delete brand?');" class="inline">
                                <input type="hidden" name="brand_id" value="<?php echo $b['brand_id']; ?>">
                                <input type="hidden" name="delete_brand" value="1">
                                <button type="submit"
                                  class="px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-rose-50 text-rose-500 rounded border border-rose-100 hover:bg-rose-500 hover:text-white">Delete</button>
                              </form>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; else: ?>
                      <tr>
                        <td colspan="3" class="px-10 py-4 text-[10px] italic text-slate-400">No brands found.</td>
                      </tr>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  <div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeEditModal()"></div>
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 max-h-[90vh] overflow-y-auto">
      <h3 class="text-lg font-bold text-slate-900 mb-6">Edit Brand & Models</h3>
      <form method="post" class="space-y-4">
        <input type="hidden" name="update_brand" value="1">
        <input type="hidden" name="brand_id" id="edit_brand_id">

        <div>
          <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Category</label>
          <select name="category_id" id="edit_category_id" required class="input-field">
            <?php foreach ($cats as $cat): ?>
              <option value="<?php echo $cat['category_id']; ?>">
                <?php echo htmlspecialchars($cat['category_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Brand Name</label>
          <input type="text" name="brand_name" id="edit_brand_name" required class="input-field">
        </div>

        <div class="border-t border-slate-100 my-4 pt-4">
          <div class="flex items-center justify-between mb-2">
            <label class="block text-[10px] font-black text-slate-400 uppercase">Associated Models</label>
            <button type="button" onclick="addNewModelInput()"
              class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded hover:bg-blue-100">+ Add
              Model</button>
          </div>
          <div id="models_container" class="space-y-2">
            <!-- Dynamic Inputs go here -->
          </div>
        </div>

        <div class="flex gap-3 pt-2">
          <button type="button" onclick="closeEditModal()"
            class="flex-1 py-3 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl hover:bg-slate-200">Cancel</button>
          <button type="submit"
            class="flex-1 py-3 bg-blue-600 text-white text-xs font-bold rounded-xl hover:bg-blue-700 shadow-lg">Save
            Changes</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // 1. Inject PHP array into JS
    const allModels = <?php echo json_encode($modelsByBrand); ?>;

    function openEditModal(brandId, brandName, catId) {
      document.getElementById('edit_brand_id').value = brandId;
      document.getElementById('edit_brand_name').value = brandName;
      document.getElementById('edit_category_id').value = catId;

      // 2. Clear & Populate Models
      const container = document.getElementById('models_container');
      container.innerHTML = '';

      const brandModels = allModels[brandId] || [];
      if (brandModels.length === 0) {
        container.innerHTML = '<p class="text-xs text-slate-400 italic" id="no_models_msg">No models found for this brand.</p>';
      } else {
        brandModels.forEach(model => {
          addModelRow(model.model_id, model.model_name);
        });
      }

      document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
      document.getElementById('editModal').classList.add('hidden');
    }

    function addModelRow(id, name) {
      // Remove "no models" message if exists
      const noMsg = document.getElementById('no_models_msg');
      if (noMsg) noMsg.remove();

      const container = document.getElementById('models_container');
      const div = document.createElement('div');
      div.className = 'flex gap-2 items-center';

      // Hidden Input for Delete (initially disabled)
      const deleteInput = document.createElement('input');
      deleteInput.type = 'hidden';
      deleteInput.name = 'delete_model_ids[]';
      deleteInput.value = id;
      deleteInput.disabled = true; // Only enabled when delete button clicked

      div.innerHTML = `
        <input type="text" name="models[${id}]" value="${name}" class="input-field text-xs py-2" required>
        <button type="button" onclick="markForDelete(this)" class="p-2 text-slate-400 hover:text-rose-500 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
        </button>
      `;
      div.appendChild(deleteInput);
      container.appendChild(div);
    }

    function addNewModelInput() {
      const container = document.getElementById('models_container');
      // Remove "no models" message if exists
      const noMsg = document.getElementById('no_models_msg');
      if (noMsg) noMsg.remove();

      const div = document.createElement('div');
      div.className = 'flex gap-2 items-center';
      div.innerHTML = `
        <input type="text" name="new_models[]" placeholder="New Model Name" class="input-field text-xs py-2 border-blue-200 bg-blue-50/50" required>
        <button type="button" onclick="this.parentElement.remove()" class="p-2 text-slate-400 hover:text-rose-500 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
      `;
      container.appendChild(div);
    }

    function markForDelete(btn) {
      const div = btn.parentElement;
      const input = div.querySelector('input[type="text"]');
      const hiddenDel = div.querySelector('input[name="delete_model_ids[]"]');

      // Visual feedback
      div.classList.add('hidden'); // Hide the row
      hiddenDel.disabled = false;  // Enable the deletion flag
    }


  </script>
</body>

</html>