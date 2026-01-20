<header
  class="fixed inset-x-0 top-0 z-50 transition-all duration-300 bg-slate-900/95 backdrop-blur-md border-b border-slate-800">
  <nav aria-label="Global" class="mx-auto max-w-7xl flex items-center justify-between p-6 lg:px-8">

    <div class="flex lg:flex-1">
      <a href="index.php" class="-m-1.5 p-1.5 flex items-center gap-3 group">
        <div class="bg-cyan-600/10 p-2 rounded-xl border border-cyan-500/20 transition-transform group-hover:scale-110">
          <!-- Using simple SVG logo or existing img with filter if needed. Assuming img is white/transparent -->
          <img src="css/img/jomrepair_logo.png" alt="JomRepair" class="h-6 w-auto brightness-0 invert" />
        </div>
        <span class="text-xl font-extrabold tracking-tight text-white">
          JomRepair<span class="text-cyan-400">.</span>
        </span>
      </a>
    </div>

    <div class="flex lg:hidden">
      <button type="button" onclick="document.getElementById('mobile-menu').showModal()"
        class="-m-2.5 inline-flex items-center justify-center rounded-xl p-2.5 text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
        <span class="sr-only">Open main menu</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-6">
          <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>
    </div>

    <div class="hidden lg:flex lg:gap-x-8 items-center">
      <a href="landing.php"
        class="inline-flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors tracking-tight">
        Home
      </a>

      <div class="relative group">
        <button
          class="inline-flex items-center gap-1 text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors tracking-tight">
          Services
          <svg class="w-4 h-4 opacity-50 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor"
            viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <!-- Dropdown -->
        <div
          class="absolute left-0 mt-4 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 pt-2">
          <div class="bg-slate-800 rounded-xl shadow-xl shadow-black/50 border border-slate-700 py-2 overflow-hidden">
            <a href="landing.php#about"
              class="block px-4 py-2.5 text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-cyan-400 transition-colors">About
              Us</a>
            <a href="landing.php#services"
              class="block px-4 py-2.5 text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-cyan-400 transition-colors">Repair
              Services</a>
            <a href="landing.php#contact"
              class="block px-4 py-2.5 text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-cyan-400 transition-colors">Contact
              Support</a>
          </div>
        </div>
      </div>

      <a href="customer_track.php"
        class="inline-flex items-center gap-2 rounded-lg bg-cyan-600 px-5 py-2 text-sm font-bold text-white hover:bg-cyan-500 transition-all shadow-lg shadow-cyan-900/20 hover:shadow-cyan-500/30 border border-cyan-500/50">
        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
          <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        Track Order
      </a>
    </div>
  </nav>

  <dialog id="mobile-menu"
    class="m-0 h-full max-h-none w-full max-w-none bg-transparent backdrop:bg-slate-950/80 backdrop:backdrop-blur-sm">
    <div
      class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-slate-900 p-6 sm:max-w-sm shadow-2xl border-l border-slate-800 animate-in slide-in-from-right duration-300">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="bg-cyan-600/20 p-1.5 rounded-lg border border-cyan-500/30">
            <img src="css/img/jomrepair_logo.png" alt="Logo" class="h-6 w-auto brightness-0 invert" />
          </div>
          <span class="font-bold text-white text-lg">JomRepair<span class="text-cyan-400">.</span></span>
        </div>
        <button type="button" onclick="document.getElementById('mobile-menu').close()"
          class="-m-2.5 rounded-xl p-2.5 text-slate-400 hover:bg-slate-800 hover:text-white transition-colors">
          <span class="sr-only">Close menu</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-6">
            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
      </div>

      <div class="mt-10 flow-root">
        <div class="space-y-2">
          <a href="landing.php"
            class="flex items-center gap-3 rounded-xl px-4 py-3 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-cyan-400 transition-all">
            Home
          </a>
          <a href="landing.php#services"
            class="flex items-center gap-3 rounded-xl px-4 py-3 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-cyan-400 transition-all">
            Services
          </a>
          <a href="landing.php#about"
            class="flex items-center gap-3 rounded-xl px-4 py-3 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-cyan-400 transition-all">
            About
          </a>
          <a href="landing.php#contact"
            class="flex items-center gap-3 rounded-xl px-4 py-3 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-cyan-400 transition-all">
            Contact
          </a>

          <div class="pt-6 mt-6 border-t border-slate-800">
            <a href="customer_track.php"
              class="flex w-full items-center justify-center gap-3 rounded-xl bg-cyan-600 px-4 py-4 text-center text-base font-bold text-white shadow-lg shadow-cyan-900/20 hover:bg-cyan-500 border border-cyan-400/20 transition-all">
              Track Repair Status
            </a>
          </div>
        </div>
      </div>
    </div>
  </dialog>
</header>

<script>
  // Simple scroll effect if needed, but we're keeping it fixed dark for consistency now
  // leaving empty or removing listener if we want it always dark.
  // Let's keep it always dark as per "Tech" theme.
</script>