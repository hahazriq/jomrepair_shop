<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JomRepairShop - Professional Phone Repair Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-pattern {
            background-color: #0f172a;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #06b6d4;
            /* cyan-500 */
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-700 antialiased selection:bg-cyan-500 selection:text-white">

    <!-- Use the common navbar -->
    <?php include 'navbarcustomer.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden hero-pattern">

        <!-- Background Gradient Glow -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none">
            <div class="absolute top-20 right-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-block px-4 py-1.5 mb-6 rounded-full bg-slate-800 border border-slate-700">
                        <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest">Premium Repair
                            Service</span>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight tracking-tight">
                        Expert Tech <br>
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Restoration
                            Services</span>
                    </h1>
                    <p class="text-xl text-slate-400 mb-8 leading-relaxed max-w-lg">
                        We don't just fix phones; we restore your digital connection. Fast, precise, and professional
                        repairs for all modern devices.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="customer_submit.php"
                            class="bg-cyan-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-cyan-500 transition-all shadow-lg shadow-cyan-900/20 inline-flex items-center gap-2 group">
                            <svg class="w-5 h-5 group-hover:animate-pulse" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            Start Repair Job
                        </a>
                        <a href="#contact"
                            class="bg-slate-800 text-slate-300 px-8 py-4 rounded-xl font-bold text-lg border border-slate-700 hover:bg-slate-700 hover:text-white transition-all inline-flex items-center gap-2">
                            Contact Support
                        </a>
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-800 grid grid-cols-3 gap-8">
                        <div>
                            <div class="text-3xl font-black text-white">500+</div>
                            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Devices Fixed
                            </div>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">98%</div>
                            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Success Rate
                            </div>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">24h</div>
                            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Avg Turnaround
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:block relative">
                    <!-- Tech illustration/placeholder -->
                    <div class="relative z-10 bg-slate-900 rounded-3xl p-2 border border-slate-800 shadow-2xl">
                        <div class="bg-slate-950 rounded-2xl p-2 border border-slate-800 overflow-hidden">
                            <img src="css/img/repair.png" alt="Phone Repair Service"
                                class="w-full h-auto block rounded-xl object-cover">
                        </div>
                    </div>
                    <!-- Decorative circuit elements -->
                    <div
                        class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl -z-10 blur-xl opacity-50">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 px-4 sm:px-6 lg:px-8 bg-slate-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-cyan-600 uppercase tracking-widest mb-2">Who We Are</h2>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-6">Professional <span
                        class="text-cyan-600">Technicians</span></h2>
                <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                    Merging technical expertise with premium service standards.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div class="order-2 md:order-1">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="card-hover bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                            <div
                                class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-cyan-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-slate-900 mb-2">Certified Pros</h4>
                            <p class="text-sm text-slate-500">Tier-1 Qualified Techs</p>
                        </div>
                        <div class="card-hover bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                            <div
                                class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-cyan-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-slate-900 mb-2">Rapid Turnaround</h4>
                            <p class="text-sm text-slate-500">Same-Day Processing</p>
                        </div>
                        <div class="card-hover bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                            <div
                                class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-cyan-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-slate-900 mb-2">Clear Pricing</h4>
                            <p class="text-sm text-slate-500">No Hidden Costs</p>
                        </div>
                        <div class="card-hover bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                            <div
                                class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-cyan-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-slate-900 mb-2">Service Warranty</h4>
                            <p class="text-sm text-slate-500">1-Week Coverage</p>
                        </div>
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    <h3 class="text-3xl font-bold text-slate-900 mb-6">Technical Excellence</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        JomRepairShop operates at the intersection of speed and quality. Our lab is equipped with
                        commercial-grade diagnostic tools to identify hardware faults down to the circuit level.
                    </p>
                    <p class="text-slate-600 mb-6 leading-relaxed">
                        We prioritize data integrity and device safety. Every repair follows a strict protocol to ensure
                        your device returns to you not just fixed, but fully optimized.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            ESD-Safe Environment
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Original Grade Components
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 font-medium">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Post-Repair Quality Check
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services / Repair Solutions Section -->
    <section id="services" class="relative py-24 px-4 sm:px-6 lg:px-8 bg-slate-50">
        <!-- Visual Divider -->
        <div class="absolute top-0 inset-x-0 h-px bg-slate-200"></div>
        <div class="max-w-7xl mx-auto relative">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-cyan-600 uppercase tracking-widest mb-2">What We Do</h2>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-4">Repair <span
                        class="text-cyan-600">Solutions</span></h2>
                <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                    Commercial grade repairs for consumer devices.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div
                        class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center mb-6 shadow-xl shadow-slate-900/10">
                        <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Screen & Display</h3>
                    <p class="text-slate-600 mb-6 text-sm leading-relaxed">
                        Precision glass alignment and digitizer calibration. We restore the vibrant clarity of your
                        device's original display.
                    </p>
                    <ul class="space-y-2 text-sm text-slate-500 font-medium">
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500"></div> True Tone Retention
                        </li>
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500"></div> Oleophobic Coating
                        </li>
                    </ul>
                </div>

                <!-- Service 2 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div
                        class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center mb-6 shadow-xl shadow-slate-900/10">
                        <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Power Systems</h3>
                    <p class="text-slate-600 mb-6 text-sm leading-relaxed">
                        Battery degradation analysis and replacement using high-capacity, safe battery cells.
                    </p>
                    <ul class="space-y-2 text-sm text-slate-500 font-medium">
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500"></div> 100% Health Restoration
                        </li>
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500"></div> Charging Port Cleaning
                        </li>
                    </ul>
                </div>

                <!-- Service 3 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div
                        class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center mb-6 shadow-xl shadow-slate-900/10">
                        <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Logic Board</h3>
                    <p class="text-slate-600 mb-6 text-sm leading-relaxed">
                        Complex component level diagnostics. We handle water damage, shorts, and soldering.
                    </p>
                    <ul class="space-y-2 text-sm text-slate-500 font-medium">
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500"></div> Ultrasonic Cleaning
                        </li>
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500"></div> Micro-soldering
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Repair Section -->
    <!-- Visual Divider -->
    <div class="w-full h-px bg-slate-200"></div>

    <!-- What We Repair Section -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-slate-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-cyan-600 uppercase tracking-widest mb-2">Supported Devices</h2>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-4">What We <span
                        class="text-cyan-600">Repair</span></h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <!-- Phone -->
                <div
                    class="card-hover bg-white p-8 rounded-3xl border border-slate-200 shadow-sm text-center group relative overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-b from-transparent to-slate-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-64 h-64 mx-auto mb-6 p-4 bg-slate-50 rounded-2xl group-hover:bg-cyan-50 transition-colors duration-300">
                            <img src="css/img/smartphones.png" alt="Smartphone Repair"
                                class="w-full h-full object-contain drop-shadow-md transform group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Smartphones</h3>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-xs mx-auto">
                            Full-spectrum diagnostics and repairs for all major brands. From OLED screen replacements to
                            complex motherboard microsoldering.
                        </p>
                    </div>
                </div>

                <!-- Tablet -->
                <div
                    class="card-hover bg-white p-8 rounded-3xl border border-slate-200 shadow-sm text-center group relative overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-b from-transparent to-slate-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-64 h-64 mx-auto mb-6 p-4 bg-slate-50 rounded-2xl group-hover:bg-cyan-50 transition-colors duration-300">
                            <img src="css/img/tablets.png" alt="Tablet Repair"
                                class="w-full h-full object-contain drop-shadow-md transform group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Tablets</h3>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-xs mx-auto">
                            Precision digitizer alignment and battery rejuvenation. We handle iPad Pro, Samsung Galaxy
                            Tab, and Surface Pro devices.
                        </p>
                    </div>
                </div>

                <!-- Laptop -->
                <div
                    class="card-hover bg-white p-8 rounded-3xl border border-slate-200 shadow-sm text-center group relative overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-b from-transparent to-slate-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-64 h-64 mx-auto mb-6 p-4 bg-slate-50 rounded-2xl group-hover:bg-cyan-50 transition-colors duration-300">
                            <img src="css/img/laptops.png" alt="Laptop Repair"
                                class="w-full h-full object-contain drop-shadow-md transform group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Laptops</h3>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-xs mx-auto">
                            Hardware acceleration and component-level logic board recovery. Expert service for MacBook,
                            Dell XPS, and gaming rigs.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Extended Support Banner -->
            <div class="mt-20 relative rounded-3xl overflow-hidden shadow-2xl group cursor-pointer">
                <!-- Background Image & Overlay -->
                <div class="absolute inset-0">
                    <img src="css/img/main_menu.jpg" alt="More Services"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-transparent"></div>
                </div>

                <!-- Content -->
                <div
                    class="relative z-10 p-10 md:p-16 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
                    <div class="max-w-2xl">
                        <!-- Badge -->
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-900/30 border border-cyan-500/30 mb-4 backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                            <span class="text-xs font-bold text-cyan-300 uppercase tracking-widest">Extended
                                Support</span>
                        </div>

                        <!-- Heading -->
                        <h3 class="text-3xl md:text-5xl font-black text-white mb-6 leading-tight">
                            More than just <br>
                            <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-emerald-400">standard
                                repairs.</span>
                        </h3>

                        <!-- Description -->
                        <p class="text-slate-300 text-lg leading-relaxed mb-8">
                            We don't limit ourselves to the basics. If it has electronic components and power flow, our
                            engineering team can likely diagnose and restore it to operational status.
                        </p>

                        <!-- CTA -->
                        <!-- CTA -->
                        <a href="customer_submit.php"
                            class="inline-flex items-center gap-2 px-8 py-4 bg-white text-slate-900 rounded-xl font-bold uppercase tracking-wider hover:bg-cyan-50 transition-colors shadow-lg shadow-white/10 group-hover:shadow-cyan-500/20">
                            Start With Us Now
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 px-4 sm:px-6 lg:px-8 bg-slate-900 relative overflow-hidden">
        <!-- Background accents -->
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-cyan-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Information -->
                <div class="space-y-12">
                    <div>
                        <h2 class="text-4xl font-black text-white mb-6">Initialize <span
                                class="text-cyan-400">Connection</span></h2>
                        <p class="text-slate-400 text-lg leading-relaxed">
                            Have a broken device? Reach out to our engineering team for a quick consultation.
                        </p>
                    </div>

                    <div class="grid gap-6">
                        <div
                            class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700/50 hover:bg-slate-800 transition-colors">
                            <h3 class="font-bold text-white text-lg mb-1">Visit HQ</h3>
                            <p class="text-slate-400 text-sm">123 Repair Street, Tech City, KL 50000</p>
                        </div>
                        <div
                            class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700/50 hover:bg-slate-800 transition-colors">
                            <h3 class="font-bold text-white text-lg mb-1">Direct Line</h3>
                            <p class="text-slate-400 text-sm">+60 12-345 6789 (Mon-Sat: 09:00 - 19:00)</p>
                        </div>
                        <div
                            class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700/50 hover:bg-slate-800 transition-colors">
                            <h3 class="font-bold text-white text-lg mb-1">Digital Support</h3>
                            <p class="text-slate-400 text-sm">support@jomrepairshop.com</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-slate-800 p-8 md:p-10 rounded-3xl shadow-2xl border border-slate-700">
                    <form class="space-y-6">
                        <div>
                            <label
                                class="block text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">Identifier</label>
                            <input type="text"
                                class="w-full bg-slate-900/50 text-white px-4 py-3 rounded-xl border border-slate-600 focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-all placeholder-slate-600"
                                placeholder="Name">
                        </div>
                        <div>
                            <label class="block text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">Comms
                                Channel</label>
                            <input type="email"
                                class="w-full bg-slate-900/50 text-white px-4 py-3 rounded-xl border border-slate-600 focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-all placeholder-slate-600"
                                placeholder="Email Address">
                        </div>
                        <div>
                            <label class="block text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">Query
                                Specs</label>
                            <textarea rows="4"
                                class="w-full bg-slate-900/50 text-white px-4 py-3 rounded-xl border border-slate-600 focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-all resize-none placeholder-slate-600"
                                placeholder=" Describe the issue..."></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-cyan-600 text-white px-6 py-4 rounded-xl font-bold text-sm tracking-widest uppercase hover:bg-cyan-500 transition-all shadow-lg hover:shadow-cyan-500/25">
                            Transmit Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-12 px-4 sm:px-6 lg:px-8 border-t border-slate-900">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center border border-slate-700">
                        <span class="text-cyan-500 font-bold">JR</span>
                    </div>
                    <span class="text-lg font-bold text-white">JomRepairShop</span>
                </div>

                <div class="text-sm">
                    &copy; 2026 JomRepairShop Systems. All rights reserved.
                </div>

                <div class="flex gap-6">
                    <a href="#" class="hover:text-cyan-400 transition-colors">Privacy</a>
                    <a href="#" class="hover:text-cyan-400 transition-colors">Terms</a>
                </div>
            </div>
        </div>
    </footer>


</body>

</html>