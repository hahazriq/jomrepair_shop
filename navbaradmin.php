<?php
// $activePage can be: 'menu', 'dashboard', 'jobs', 'brands', 'colors'
$activePage = $activePage ?? '';
?>

<header class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 hidden md:flex flex-col shadow-sm">
    <div class="flex items-center gap-3 px-8 py-10">
        <div class="relative">
            <img src="css/img/jomrepair_logo.png" alt="Logo" class="h-10 w-auto relative z-10">
            <div class="absolute inset-0 bg-blue-500/10 blur-xl rounded-full"></div>
        </div>
        <div>
            <p class="text-sm font-extrabold text-slate-900 tracking-tight leading-none">JOMREPAIR</p>
            <p class="text-[10px] text-blue-600 uppercase font-black tracking-widest mt-1">Admin Panel</p>
        </div>
    </div>

    <nav class="flex-1 px-4 space-y-1.5 text-sm font-semibold">
        <a href="main_menu_staff.php" class="group flex items-center gap-3 rounded-2xl px-4 py-3.5 transition-all duration-200
            <?php echo $activePage === 'menu'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
            <span>Main Menu</span>
        </a>

        <a href="dashboard.php" class="group flex items-center gap-3 rounded-2xl px-4 py-3.5 transition-all duration-200
            <?php echo $activePage === 'dashboard'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>Analytics</span>
        </a>

        <a href="admin_jobs_list.php" class="group flex items-center gap-3 rounded-2xl px-4 py-3.5 transition-all duration-200
            <?php echo $activePage === 'jobs'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Repair Jobs</span>
        </a>

        <a href="admin_brands.php" class="group flex items-center gap-3 rounded-2xl px-4 py-3.5 transition-all duration-200
            <?php echo $activePage === 'brands'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <span>Brands</span>
        </a>

        <a href="admin_colors.php" class="group flex items-center gap-3 rounded-2xl px-4 py-3.5 transition-all duration-200
            <?php echo $activePage === 'colors'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
            </svg>
            <span>Colors</span>
        </a>

        <a href="admin_users.php" class="group flex items-center gap-3 rounded-2xl px-4 py-3.5 transition-all duration-200
            <?php echo $activePage === 'users'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span>Staff Management</span>
        </a>
    </nav>

    <div class="p-6 border-t border-slate-100">
        <a href="logout_process.php"
            class="flex items-center justify-center gap-2 w-full rounded-2xl bg-red-50 px-4 py-3.5 text-sm font-bold text-red-600 hover:bg-red-600 hover:text-white transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Log Out</span>
        </a>
    </div>
</header>

<header class="md:hidden fixed inset-x-0 top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200">
    <nav class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center gap-3">
            <img src="css/img/jomrepair_logo.png" alt="Logo" class="h-8 w-auto">
            <span class="text-xs font-black text-slate-900 uppercase tracking-widest">Admin</span>
        </div>
        <button type="button" onclick="document.getElementById('mobile-menu-overlay').classList.toggle('hidden')"
            class="inline-flex items-center justify-center rounded-xl p-2.5 text-slate-500 bg-slate-50 border border-slate-200 shadow-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                <path d="M4 6h16M4 12h16m-7 6h7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </nav>

    <div id="mobile-menu-overlay" class="hidden fixed inset-0 z-50 bg-white p-8">
        <div class="flex justify-between items-center mb-10">
            <span class="text-2xl font-black text-slate-900 italic">Menu</span>
            <button onclick="document.getElementById('mobile-menu-overlay').classList.add('hidden')"
                class="text-slate-400 bg-slate-100 p-2 rounded-full">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <div class="space-y-6">
            <a href="main_menu_staff.php"
                class="block text-2xl font-bold <?php echo $activePage === 'menu' ? 'text-blue-600' : 'text-slate-400'; ?>">Main
                Menu</a>
            <a href="dashboard.php"
                class="block text-2xl font-bold <?php echo $activePage === 'dashboard' ? 'text-blue-600' : 'text-slate-400'; ?>">Analytics</a>
            <a href="admin_jobs_list.php"
                class="block text-2xl font-bold <?php echo $activePage === 'jobs' ? 'text-blue-600' : 'text-slate-400'; ?>">Repair
                Jobs</a>
            <a href="admin_users.php"
                class="block text-2xl font-bold <?php echo $activePage === 'users' ? 'text-blue-600' : 'text-slate-400'; ?>">Staff
                Management</a>
            <div class="pt-8 border-t border-slate-100 mt-10">
                <a href="logout_process.php" class="text-red-500 font-bold text-xl uppercase tracking-tight">Logout
                    &rarr;</a>
            </div>
        </div>
    </div>
</header>