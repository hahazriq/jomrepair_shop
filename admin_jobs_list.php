<?php
session_start();
require 'conn/config.php';

// Only admin can view
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

$message = '';
$error = '';

// Handle Delete Job
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_job'])) {
  $jobIdDel = trim($_POST['job_id']);

  if ($jobIdDel) {
    try {
      $pdo->beginTransaction();

      // 1. Get Customer ID before deleting the job
      $stmtGetCust = $pdo->prepare("SELECT customer_id FROM jobs WHERE job_id = ?");
      $stmtGetCust->execute([$jobIdDel]);
      $custId = $stmtGetCust->fetchColumn();

      // 2. Delete related records 
      $pdo->prepare("DELETE FROM payments WHERE job_id = ?")->execute([$jobIdDel]);
      $pdo->prepare("DELETE FROM job_status_history WHERE job_id = ?")->execute([$jobIdDel]);
      $pdo->prepare("DELETE FROM job_images WHERE job_id = ?")->execute([$jobIdDel]);

      // 3. Delete the Job
      $stmtDel = $pdo->prepare("DELETE FROM jobs WHERE job_id = ?");
      if ($stmtDel->execute([$jobIdDel])) {

        // 4. Check if we should delete the user (orphaned account check)
        if ($custId) {
          $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE customer_id = ?");
          $stmtCheck->execute([$custId]);
          $remainingJobs = $stmtCheck->fetchColumn();

          if ($remainingJobs == 0) {
            // Safe to delete customer profile and user
            $pdo->prepare("DELETE FROM customer_profiles WHERE user_id = ?")->execute([$custId]);
            $pdo->prepare("DELETE FROM users WHERE user_id = ?")->execute([$custId]);
            $message = "Job #$jobIdDel and associated unused customer account deleted successfully.";
          } else {
            $message = "Job #$jobIdDel deleted. Customer account kept (has other jobs).";
          }
        } else {
          $message = "Job #$jobIdDel deleted successfully.";
        }

        $pdo->commit();
      } else {
        $pdo->rollBack();
        $error = "Failed to delete job.";
      }
    } catch (Exception $e) {
      $pdo->rollBack();
      $error = "Error: " . $e->getMessage();
    }
  }
}

// Fetch all brands for filter
$brandsStmt = $pdo->query("SELECT DISTINCT brand_name FROM brands ORDER BY brand_name");
$allBrands = $brandsStmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch device categories for filter
$catsStmt = $pdo->query("SELECT * FROM device_categories ORDER BY category_name");
$categories = $catsStmt->fetchAll(PDO::FETCH_ASSOC);

// Read filters
$search = trim($_GET['search'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$category_id = trim($_GET['category_id'] ?? '');
$color = trim($_GET['color'] ?? '');
$phase = trim($_GET['phase'] ?? '');
$created = trim($_GET['created'] ?? '');

// Build base query
$sql = "SELECT 
            j.job_id, uc.name as customer_name, cp.phone as customer_phone, j.phase, j.problem_description, j.created_at,
            b.brand_name as brand, dm.model_name as model, co.color_name as color, dc.category_name,
            u1.name as checker_name,
            u2.name as repairer_name,
            p.amount as agreed_price
        FROM jobs j
        LEFT JOIN users uc ON j.customer_id = uc.user_id
        LEFT JOIN customer_profiles cp ON uc.user_id = cp.user_id
        LEFT JOIN brands b ON j.brand_id = b.brand_id
        LEFT JOIN device_models dm ON j.model_id = dm.model_id
        LEFT JOIN colors co ON j.color_id = co.color_id
        LEFT JOIN device_categories dc ON b.category_id = dc.category_id
        LEFT JOIN users u1 ON j.assigned_checker = u1.user_id
        LEFT JOIN users u2 ON j.assigned_repairer = u2.user_id
        LEFT JOIN payments p ON j.job_id = p.job_id
        WHERE 1=1";

$params = [];

// Search
if ($search !== '') {
  $sql .= " AND (
                uc.name  LIKE :search
                OR cp.phone LIKE :search
                OR dm.model_name LIKE :search
                OR j.problem_description   LIKE :search
              )";
  $params[':search'] = '%' . $search . '%';
}

// Category filter
if ($category_id !== '') {
  $sql .= " AND b.category_id = :cat_id";
  $params[':cat_id'] = $category_id;
}

// Brand filter
if ($brand !== '') {
  $sql .= " AND b.brand_name = :brand";
  $params[':brand'] = $brand;
}

// Phase filter
if ($phase !== '') {
  $sql .= " AND j.phase = :phase";
  $params[':phase'] = $phase;
}

if ($created !== '') {
  $sql .= " AND DATE(j.created_at) = :created";
  $params[':created'] = $created;
}

$sql .= " ORDER BY j.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$colors = [];
$phases = ['Submitted', 'Checking', 'Pending', 'Repairing', 'Pickup', 'Completed', 'Cancelled'];

$phaseCounts = [
  'Submitted' => 0,
  'Checking' => 0,
  'Pending' => 0,
  'Repairing' => 0,
  'Pickup' => 0,
  'Completed' => 0,
  'Cancelled' => 0,
];
foreach ($jobs as $j) {
  if (isset($phaseCounts[$j['phase']])) {
    $phaseCounts[$j['phase']]++;
  }
}
$totalJobs = count($jobs);
$inProgress = $phaseCounts['Submitted'] + $phaseCounts['Checking'] +
  $phaseCounts['Pending'] + $phaseCounts['Repairing'] + $phaseCounts['Pickup'];

$activePage = 'jobs';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Jobs | JomRepair</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
    .glass-nav { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid #e2e8f0; }
    .card-modern { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
    .table-container::-webkit-scrollbar { height: 8px; }
    .table-container::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
  </style>
</head>
<body>
  <?php include 'navbaradmin.php'; ?>

  <div class="md:pl-64 min-h-screen">
    <div class="fixed inset-x-0 top-0 z-30 hidden md:block md:pl-64 glass-nav">
      <div class="flex items-center justify-between px-8 py-4">
        <div>
          <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-600 leading-none mb-1">ADMIN • JOBS</p>
          <h1 class="text-xl font-bold text-slate-900">All repair jobs</h1>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-xs text-slate-400">Logged in as <span class="font-bold text-slate-900"><?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></span></p>
            </div>
        </div>
      </div>
    </div>

    <main class="pt-24 px-8 pb-12">
      <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="card-modern p-5 border-l-4 border-l-blue-600 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total jobs</p>
          <p class="mt-1 text-3xl font-black text-slate-900"><?php echo $totalJobs; ?></p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-slate-400 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Submitted</p>
          <p class="mt-1 text-3xl font-black text-slate-900"><?php echo $phaseCounts['Submitted']; ?></p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-amber-500 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">In progress</p>
          <p class="mt-1 text-3xl font-black text-amber-600"><?php echo $inProgress; ?></p>
          <p class="text-[10px] text-slate-400 mt-1">Submitted, checking, pending, repairing, pickup</p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-orange-400 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Checking</p>
          <p class="mt-1 text-3xl font-black text-orange-500"><?php echo $phaseCounts['Checking']; ?></p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-blue-400 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Repairing</p>
          <p class="mt-1 text-3xl font-black text-blue-500"><?php echo $phaseCounts['Repairing']; ?></p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-amber-600 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pending</p>
          <p class="mt-1 text-3xl font-black text-amber-700"><?php echo $phaseCounts['Pending']; ?></p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-emerald-500 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Completed</p>
          <p class="mt-1 text-3xl font-black text-emerald-600"><?php echo $phaseCounts['Completed']; ?></p>
        </div>

        <div class="card-modern p-5 border-l-4 border-l-rose-500 bg-white">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Cancelled</p>
          <p class="mt-1 text-3xl font-black text-rose-600"><?php echo $phaseCounts['Cancelled']; ?></p>
        </div>
      </div>

      <section class="card-modern mb-8 overflow-hidden bg-white">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
            <h2 class="text-xs font-black uppercase tracking-widest text-slate-700">Search & filter</h2>
        </div>
        <form method="get" class="p-6">
          <div class="grid gap-4 md:grid-cols-4 items-end">
            <div class="md:col-span-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Search (customer / phone / model / fault)</label>
                <div class="relative">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="w-full rounded-lg bg-slate-50 border border-slate-200 px-4 py-2 text-sm outline-none focus:border-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Category</label>
                <select name="category_id" class="w-full rounded-lg bg-slate-50 border border-slate-200 px-4 py-2 text-sm outline-none">
                    <option value="">All</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['category_id']); ?>" <?php if ($category_id == $cat['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['category_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Brand</label>
                <select name="brand" class="w-full rounded-lg bg-slate-50 border border-slate-200 px-4 py-2 text-sm outline-none">
                    <option value="">All</option>
                    <?php foreach ($allBrands as $b): ?>
                        <option value="<?php echo htmlspecialchars($b); ?>" <?php if ($brand === $b) echo 'selected'; ?>><?php echo htmlspecialchars($b); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Phase</label>
                <select name="phase" class="w-full rounded-lg bg-slate-50 border border-slate-200 px-4 py-2 text-sm outline-none">
                    <option value="">All</option>
                    <?php foreach ($phases as $p): ?>
                        <option value="<?php echo $p; ?>" <?php if ($phase === $p) echo 'selected'; ?>><?php echo $p; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="md:col-span-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Created date</label>
                <input type="date" name="created" value="<?php echo htmlspecialchars($created); ?>" class="w-full rounded-lg bg-slate-50 border border-slate-200 px-4 py-2 text-sm outline-none">
            </div>
            <div class="md:col-span-3 flex justify-end gap-2">
                <a href="admin_jobs_list.php" class="px-4 py-2 rounded-lg bg-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-300">Reset</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-500 text-xs font-bold text-white hover:bg-emerald-600">Apply filters</button>
            </div>
          </div>
        </form>
      </section>

      <section class="card-modern overflow-hidden bg-white">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xs font-black uppercase tracking-widest text-slate-700">Jobs list</h2>
            <span class="text-[10px] font-bold text-slate-400"><?php echo count($jobs); ?> job(s) found</span>
        </div>
        <div class="overflow-x-auto table-container">
          <table class="w-full text-left">
            <thead class="bg-slate-50/50">
              <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                <th class="px-6 py-4">Job ID</th>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Phone</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Brand</th>
                <th class="px-6 py-4">Model</th>
                <th class="px-6 py-4">Fault</th>
                <th class="px-6 py-4">Phase</th>
                <th class="px-6 py-4">Checker</th>
                <th class="px-6 py-4">Repairer</th>
                <th class="px-6 py-4">Agreed price</th>
                <th class="px-6 py-4">Created</th>
                <th class="px-6 py-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($jobs as $job): ?>
                <tr class="hover:bg-slate-50/80 transition-colors">
                  <td class="px-6 py-4 text-xs text-slate-600">#<?php echo htmlspecialchars($job['job_id']); ?></td>
                  <td class="px-6 py-4 text-xs font-bold text-slate-900"><?php echo htmlspecialchars($job['customer_name']); ?></td>
                  <td class="px-6 py-4 text-xs text-slate-500"><?php echo htmlspecialchars($job['customer_phone']); ?></td>
                  <td class="px-6 py-4">
                      <span class="px-2 py-1 rounded-md bg-blue-50 text-blue-600 text-[10px] font-bold border border-blue-100 uppercase"><?php echo htmlspecialchars($job['category_name'] ?? '-'); ?></span>
                  </td>
                  <td class="px-6 py-4 text-xs text-slate-700"><?php echo htmlspecialchars($job['brand']); ?></td>
                  <td class="px-6 py-4">
                      <p class="text-xs font-bold text-slate-800 leading-tight"><?php echo htmlspecialchars($job['model']); ?></p>
                      <p class="text-[10px] text-slate-400"><?php echo htmlspecialchars($job['color']); ?></p>
                  </td>
                  <td class="px-6 py-4 text-xs text-slate-500 truncate max-w-[150px]"><?php echo htmlspecialchars($job['problem_description']); ?></td>
                  <td class="px-6 py-4">
                    <?php
                      $phaseClass = [
                        'Submitted' => 'bg-slate-100 text-slate-600',
                        'Checking'  => 'bg-amber-100 text-amber-700',
                        'Pending'   => 'bg-amber-100 text-amber-700',
                        'Repairing' => 'bg-blue-100 text-blue-700',
                        'Pickup'    => 'bg-indigo-100 text-indigo-700',
                        'Completed' => 'bg-emerald-100 text-emerald-700',
                        'Cancelled' => 'bg-rose-100 text-rose-700',
                      ];
                    ?>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest <?php echo $phaseClass[$job['phase']] ?? 'bg-slate-100'; ?>">
                        <?php echo htmlspecialchars($job['phase']); ?>
                    </span>
                  </td>
                  <td class="px-6 py-4 text-xs text-slate-500"><?php echo $job['checker_name'] ?: '-'; ?></td>
                  <td class="px-6 py-4 text-xs text-slate-500"><?php echo $job['repairer_name'] ?: '-'; ?></td>
                  <td class="px-6 py-4 text-xs font-black text-slate-900">RM <?php echo number_format((float) $job['agreed_price'], 2); ?></td>
                  <td class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase"><?php echo date('Y-m-d H:i:s', strtotime($job['created_at'])); ?></td>
                  <td class="px-6 py-4">
                      <div class="flex items-center justify-end gap-2">
                          <a href="admin_job_edit.php?id=<?php echo urlencode($job['job_id']); ?>" class="px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600 rounded border border-blue-100 hover:bg-blue-600 hover:text-white">View</a>
                          <form method="post" onsubmit="return confirm('⚠️ Delete Job #<?php echo $job['job_id']; ?>?');" class="inline">
                              <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                              <input type="hidden" name="delete_job" value="1">
                              <button type="submit" class="px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-rose-50 text-rose-500 rounded border border-rose-100 hover:bg-rose-500 hover:text-white">Delete</button>
                          </form>
                      </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</body>
</html>