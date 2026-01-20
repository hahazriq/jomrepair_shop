<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-slate-200">
    <nav aria-label="Global" class="max-w-[1440px] mx-auto px-6 lg:px-12 h-20 flex items-center justify-between">
        
        <div class="flex lg:flex-1">
            <a href="main_menu_staff.php" class="flex items-center gap-3 group transition-transform active:scale-95">
                <div class="bg-slate-50 p-1.5 rounded-xl border border-slate-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-all">
                    <img src="css/img/jomrepair_logo.png" alt="Logo" class="h-9 w-auto object-contain" />
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-black text-slate-900 tracking-tighter leading-none">JomRepair</span>
                    <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-[0.15em] leading-none mt-1">Repairer Portal</span>
                </div>
            </a>
        </div>
        
        <div class="flex lg:hidden">
            <button type="button" onclick="document.getElementById('mobile-menu').showModal()" class="p-2 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                <span class="sr-only">Open main menu</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-6">
                    <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <div class="hidden lg:flex items-center gap-8">
            <div class="flex items-center gap-6">
                <a href="main_menu_staff.php" 
                   class="text-[11px] font-bold uppercase tracking-widest transition-all px-2 py-1 <?php echo basename($_SERVER['PHP_SELF']) == 'main_menu_staff.php' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-500 hover:text-slate-900'; ?>">
                   Main Menu
                </a>
                <a href="repairer_dashboard.php" 
                   class="text-[11px] font-bold uppercase tracking-widest transition-all px-2 py-1 <?php echo basename($_SERVER['PHP_SELF']) == 'repairer_dashboard.php' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-500 hover:text-slate-900'; ?>">
                   My Repair Jobs
                </a>
            </div>

            <div class="h-6 w-px bg-slate-200"></div>

            <a href="logout_process.php" 
               class="flex items-center gap-2 bg-rose-50 hover:bg-rose-100 text-rose-600 px-5 py-2.5 rounded-full border border-rose-100 transition-all active:scale-95 shadow-sm shadow-rose-100/20">
                <span class="text-[11px] font-black uppercase tracking-wider">Log out</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                </svg>
            </a>
        </div>
    </nav>

    <dialog id="mobile-menu" class="m-0 h-full max-h-full w-full max-w-full p-0 bg-white backdrop:bg-slate-900/60">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between p-6 border-b border-slate-50">
                <div class="flex items-center gap-3">
                    <img src="css/img/jomrepair_logo.png" alt="Logo" class="h-8 w-auto" />
                    <span class="font-bold text-slate-900">JomRepair</span>
                </div>
                <button type="button" onclick="document.getElementById('mobile-menu').close()" class="p-2 text-slate-500 hover:bg-slate-50 rounded-lg">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-6">
                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
            
            <div class="mt-10 flow-root flex-1 px-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-4 ml-2">Repairer Navigation</p>
                <div class="space-y-3">
                    <a href="main_menu_staff.php" class="flex items-center justify-between rounded-2xl px-5 py-4 text-base font-bold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700 transition-all border border-transparent hover:border-indigo-100">
                        Main Menu
                        <svg class="w-5 h-5 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="repairer_dashboard.php" class="flex items-center justify-between rounded-2xl px-5 py-4 text-base font-bold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700 transition-all border border-transparent hover:border-indigo-100">
                        My Repair Jobs
                        <svg class="w-5 h-5 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                <a href="logout_process.php" class="flex items-center justify-center gap-3 w-full rounded-2xl bg-white border border-rose-200 px-5 py-4 text-base font-bold text-rose-600 shadow-sm active:scale-95 transition-all">
                    Log out
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                </a>
            </div>
        </div>
    </dialog>
</header>