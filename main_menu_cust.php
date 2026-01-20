<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JomRepair — Premium Device Service</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            /* slate-900/60 */
            backdrop-filter: blur(12px);
            border: 1px solid rgba(148, 163, 184, 0.1);
            /* slate-400/10 */
        }

        .hero-glow {
            background: radial-gradient(circle at center, rgba(6, 182, 212, 0.15) 0%, transparent 70%);
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-200 antialiased selection:bg-cyan-500 selection:text-white">
    <?php include 'navbarcustomer.php'; ?>

    <main class="relative min-h-screen flex flex-col justify-center overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 z-0">
            <!-- Grid Pattern -->
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMTQ4LIDE2MywgMTg0LCAwLjA1KSIgc3Ryb2tlLXdpZHRoPSIxIj48cGF0aCBkPSJNMCAwaDI0djI0SDB6IiBmaWxsPSJub25lIi8+PHBhdGggZD0iTTAgMjRoMjRNMjQgMHYyNCIgLz48L3N2Zz4=')] bg-center [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))]">
            </div>

            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950 via-slate-950/90 to-slate-950"></div>

            <!-- Glow Effects -->
            <div class="absolute top-1/4 right-1/4 w-96 h-96 bg-cyan-600/20 rounded-full blur-3xl hero-glow"></div>
            <div class="absolute bottom-1/4 left-1/4 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 container mx-auto px-6 pt-20">
            <div class="max-w-4xl">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900 border border-slate-700 mb-8 backdrop-blur-sm">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-500"></span>
                    </span>
                    <span class="text-xs font-bold tracking-widest text-cyan-400 uppercase">System Operational</span>
                </div>

                <h1 class="text-5xl md:text-7xl font-black text-white tracking-tight leading-[1.1] mb-6">
                    Precision Repair using <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">certified
                        standards.</span>
                </h1>

                <p
                    class="text-lg md:text-xl text-slate-400 max-w-xl leading-relaxed mb-10 border-l-2 border-slate-700 pl-6">
                    Professional hardware diagnostics. We restore your devices using original-grade components and
                    clean-room engineering protocols.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="customer_submit.php"
                        class="bg-cyan-600 text-white px-8 py-4 rounded-xl font-bold uppercase tracking-wider text-sm hover:bg-cyan-500 transition-all duration-300 shadow-lg shadow-cyan-900/20 hover:shadow-cyan-500/20 flex items-center gap-2 group">
                        <svg class="w-5 h-5 group-hover:animate-pulse" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Initiate Repair
                    </a>
                    <a href="landing.php#services"
                        class="bg-transparent border border-slate-700 text-slate-300 px-8 py-4 rounded-xl font-bold uppercase tracking-wider text-sm hover:bg-slate-800 hover:text-white transition-all">
                        Service Menu
                    </a>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mt-24 mb-12">
                <div
                    class="glass-card p-8 rounded-2xl group hover:border-cyan-500/30 transition-all hover:translate-y-[-2px]">
                    <div
                        class="w-12 h-12 bg-slate-900 rounded-xl flex items-center justify-center mb-6 border border-slate-800 group-hover:border-cyan-500/30 transition-colors">
                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-white font-bold text-lg mb-2">Express Turnaround</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Most diagnostics completed within 24 hours.</p>
                </div>

                <div
                    class="glass-card p-8 rounded-2xl group hover:border-cyan-500/30 transition-all hover:translate-y-[-2px]">
                    <div
                        class="w-12 h-12 bg-slate-900 rounded-xl flex items-center justify-center mb-6 border border-slate-800 group-hover:border-cyan-500/30 transition-colors">
                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-white font-bold text-lg mb-2">Genuine Components</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Only OEM-grade parts with 7-day warranty
                        protection.</p>
                </div>

                <div
                    class="glass-card p-8 rounded-2xl group hover:border-cyan-500/30 transition-all hover:translate-y-[-2px]">
                    <div
                        class="w-12 h-12 bg-slate-900 rounded-xl flex items-center justify-center mb-6 border border-slate-800 group-hover:border-cyan-500/30 transition-colors">
                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-white font-bold text-lg mb-2">Transparent Pricing</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">You approve every quote before we proceed.</p>
                </div>
            </div>
        </div>
    </main>

</body>

</html>