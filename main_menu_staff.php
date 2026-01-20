<?php
session_start();

if (!isset($_SESSION['user_code'])) {
    header('Location: index.php');
    exit;
}

$role = $_SESSION['role'] ?? 'admin';
$staff_name = $_SESSION['name']; 

$hour = date('H');
$greeting = ($hour < 12) ? "Good Morning" : (($hour < 17) ? "Good Afternoon" : "Good Evening");

$navbarFile = 'navbaradmin.php';
if ($role === 'checker') {
    $navbarFile = 'navbarchecker.php';
} elseif ($role === 'repairer') {
    $navbarFile = 'navbarrepairer.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | JomRepairShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }

        .hero-gradient {
            background: radial-gradient(circle at top right, #EFF6FF 0%, #FFFFFF 100%);
        }

        .action-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.1);
            border-color: #BFDBFE;
        }
    </style>
</head>

<body class="text-slate-800 min-h-screen hero-gradient">

    <?php
    $activePage = 'menu';
    include $navbarFile;
    ?>

    <div class="md:ml-64 relative">
        
        <div class="absolute top-0 right-0 w-1/2 h-96 bg-blue-50/50 blur-[100px] -z-10 rounded-full"></div>

        <div class="container mx-auto px-8 py-20">
            <div class="max-w-4xl">

                <div class="mb-16">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-widest mb-4">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        System Online
                    </div>
                    <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        <?php echo $greeting; ?>, <br>
                        <span class="text-blue-600"><?php echo htmlspecialchars($staff_name); ?></span>
                    </h1>
                    <p class="text-slate-500 mt-6 text-lg max-w-xl leading-relaxed">
                        Welcome back to the JomRepair management hub. Here’s what’s happening in the shop today.
                    </p>
                </div>

                <div class="action-card rounded-[2.5rem] p-10 md:p-14 mb-12">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-10">
                        
                        <div class="text-center md:text-left">
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Account Role</p>
                            <h2 class="text-3xl font-black text-slate-900 mb-4 capitalize"><?php echo $role; ?></h2>
                            <p class="text-slate-500 max-w-xs">Select a module below to manage your daily repair tasks and shop analytics.</p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                            <?php if ($role === 'admin'): ?>
                                <a href="dashboard.php"
                                    class="flex items-center justify-center gap-3 bg-blue-600 hover:bg-blue-700 text-white px-8 py-5 rounded-2xl font-bold transition-all shadow-lg shadow-blue-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    Analytics
                                </a>
                                <a href="admin_jobs_list.php"
                                    class="flex items-center justify-center gap-3 bg-white border-2 border-slate-100 hover:border-blue-200 hover:bg-blue-50 text-slate-700 px-8 py-5 rounded-2xl font-bold transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                    </svg>
                                    Manage Jobs
                                </a>

                            <?php elseif ($role === 'checker'): ?>
                                <a href="checker_dashboard.php"
                                    class="flex items-center justify-center gap-3 bg-blue-600 hover:bg-blue-700 text-white px-10 py-5 rounded-2xl font-bold transition-all shadow-lg shadow-blue-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Open Checking Portal
                                </a>

                            <?php elseif ($role === 'repairer'): ?>
                                <a href="repairer_dashboard.php"
                                    class="flex items-center justify-center gap-3 bg-blue-600 hover:bg-blue-700 text-white px-10 py-5 rounded-2xl font-bold transition-all shadow-lg shadow-blue-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Open Repair Portal
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row justify-between items-center text-slate-400 text-sm font-medium border-t border-slate-200 pt-8 gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-300">Logged in as</span>
                        <code class="bg-slate-100 px-2 py-1 rounded text-blue-600 font-bold"><?php echo htmlspecialchars($_SESSION['user_code']); ?></code>
                    </div>
                    <div class="flex items-center gap-6">
                        <span>&copy; <?php echo date('Y'); ?> JomRepairShop</span>
                        <a href="logout_process.php" class="text-red-500 hover:text-red-700 font-bold transition-colors">Sign Out</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>