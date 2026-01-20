<?php
session_start();
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html class="h-full" lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | JomRepair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            position: relative;
        }

        .gradient-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 50%);
            pointer-events: none;
        }

        .form-input {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-input:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
            transform: translateY(-1px);
        }

        .form-input:hover {
            border-color: #cbd5e1;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 14px 0 rgba(59, 130, 246, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px 0 rgba(59, 130, 246, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .card-shadow {
            box-shadow: 0 20px 60px -15px rgba(0, 0, 0, 0.1),
                0 10px 30px -10px rgba(0, 0, 0, 0.05);
        }

        .logo-glow {
            filter: drop-shadow(0 0 20px rgba(59, 130, 246, 0.4));
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .feature-badge {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .feature-badge:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .error-alert {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .label-text {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.025em;
            color: #475569;
        }
    </style>
</head>

<body class="h-full bg-slate-50">
    <div class="min-h-screen flex">

        <!-- Left Side - Branding Section -->
        <div class="hidden lg:flex lg:w-1/2 gradient-bg relative items-center justify-center p-16 overflow-hidden">

            <!-- Decorative Elements -->
            <div class="absolute top-0 left-0 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-lg text-white">
                <!-- Logo Section -->
                <div class="flex items-center gap-3 mb-16 float-animation">
                    <div class="p-3 bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 logo-glow">
                        <img src="css/img/jomrepair_logo.png" class="h-10 w-auto brightness-0 invert"
                            alt="JomRepair Logo">
                    </div>
                    <span class="text-3xl font-bold tracking-tight">JomRepair</span>
                </div>

                <!-- Headline -->
                <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Professional<br />
                    <span class="text-blue-400">Repair Management</span>
                </h1>

                <p class="text-lg text-slate-300 leading-relaxed mb-12 font-light">
                    Streamline your repair workflow with our comprehensive staff portal.
                    Track repairs, manage customers, and deliver exceptional service.
                </p>

                <!-- Feature Badges -->
                <div class="flex flex-wrap gap-3">
                    <div class="feature-badge px-5 py-2.5 rounded-full">
                        <span class="text-sm font-medium">🔒 Secure Access</span>
                    </div>
                    <div class="feature-badge px-5 py-2.5 rounded-full">
                        <span class="text-sm font-medium">⚡ Real-time Updates</span>
                    </div>
                    <div class="feature-badge px-5 py-2.5 rounded-full">
                        <span class="text-sm font-medium">📊 Analytics Dashboard</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="flex-1 flex items-center justify-center px-6 py-12 lg:px-20 bg-white relative">

            <!-- Mobile Logo -->
            <div class="lg:hidden absolute top-8 left-8 flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                    <img src="css/img/jomrepair_logo.png" class="h-6 w-auto brightness-0 invert" alt="Logo">
                </div>
                <span class="font-bold text-slate-900 text-lg">JomRepair</span>
            </div>

            <!-- Login Card -->
            <div class="w-full max-w-md">
                <div class="bg-white p-12 rounded-2xl shadow-2xl border border-slate-100">

                    <!-- Header -->
                    <div class="mb-10">
                        <h2 class="text-4xl font-bold text-slate-900 mb-3">Staff Login</h2>
                        <p class="text-slate-600">Enter your credentials to access the portal</p>
                    </div>

                    <!-- Error Message -->
                    <?php if ($error): ?>
                        <div
                            class="error-alert mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-red-800 font-medium"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form action="login_process.php" method="POST" class="space-y-6">

                        <!-- Staff Code Input -->
                        <div>
                            <label for="user_code" class="block text-sm font-semibold text-slate-700 mb-2">Staff
                                Code</label>
                            <input type="text" id="user_code" name="user_code" required
                                class="form-input w-full px-4 py-3 rounded-lg text-slate-900 font-medium placeholder-slate-400"
                                placeholder="STF-001" autocomplete="username">
                        </div>

                        <!-- Password Input -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label for="password"
                                    class="block text-sm font-semibold text-slate-700">Password</label>
                                <a href="#"
                                    class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-all">
                                    Forgot?
                                </a>
                            </div>
                            <div class="relative">
                                <input id="password" type="password" name="password" required
                                    class="form-input w-full px-4 py-3 pr-12 rounded-lg text-slate-900 font-medium placeholder-slate-400"
                                    placeholder="••••••••" autocomplete="current-password">
                                <button type="button" onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none p-1"
                                    aria-label="Toggle password visibility">
                                    <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="btn-primary w-full py-3.5 rounded-lg text-white font-semibold text-base mt-8">
                            Sign In
                        </button>
                    </form>

                    <!-- Footer -->
                    <div class="mt-10 pt-6 border-t border-slate-200">
                        <p class="text-center text-xs text-slate-500">
                            © 2026 JomRepair. All rights reserved.
                        </p>
                    </div>
                </div>

                <!-- Additional Info -->
                <p class="text-center text-sm text-slate-600 mt-8">
                    Need assistance? <a href="#"
                        class="text-blue-600 font-semibold hover:text-blue-700 hover:underline">Contact Support</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.getElementById("eye-icon");

            if (input.type === "password") {
                input.type = "text";
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
                icon.classList.add('text-blue-600');
            } else {
                input.type = "password";
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
                icon.classList.remove('text-blue-600');
            }
        }

        // Add smooth focus transitions
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function () {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>

</html>