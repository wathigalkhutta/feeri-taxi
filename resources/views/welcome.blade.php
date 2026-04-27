<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#8B5CF6">

    <title>{{ config('app.name', 'FeeriApp') }} | Ride Sharing Platform</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|inter:400,500,600,700" rel="stylesheet" />

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <style>
        /* Modern CSS Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Instrument Sans', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #fef9f9 0%, #fff5f5 50%, #fffafa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        /* تنسيقات إضافية للصفحة */
        .welcome-container {
            position: relative;
            overflow: hidden;
        }

        /* تأثير توهج خفيف على الشعار */
        .pulse-svg {
            animation: gentlePulse 3s ease-in-out infinite;
        }

        @keyframes gentlePulse {
            0%, 100% {
                filter: drop-shadow(0 0 2px rgba(139, 92, 246, 0.3));
            }
            50% {
                filter: drop-shadow(0 0 8px rgba(139, 92, 246, 0.5));
            }
        }

        /* تحسين مظهر البطاقات */
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -12px rgba(139, 92, 246, 0.2);
        }

        /* أزرار مخصصة */
        .btn-primary {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(139, 92, 246, 0.4);
        }

        .btn-outline {
            border: 1px solid #8B5CF6;
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: rgba(139, 92, 246, 0.1);
            border-color: #7C3AED;
        }

        /* تأثيرات دخول العناصر */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* إضافة التنسيقات البنفسجية للشعار */
        .purple-glow {
            filter: drop-shadow(0 0 5px rgba(139, 92, 246, 0.3));
            transition: all 0.3s ease;
        }

        .purple-glow:hover {
            filter: drop-shadow(0 0 15px rgba(139, 92, 246, 0.6));
        }

        /* تحسين وضوح الخط */
        text {
            dominant-baseline: central;
            text-anchor: middle;
        }

        /* تأثير hover للشعار */
        .car-logo:hover {
            transform: scale(1.02);
            transition: transform 0.3s ease;
        }

        /* Animated Background Particles */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(139, 92, 246, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.04) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(139, 92, 246, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Floating Orbs Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(5deg); }
            75% { transform: translateY(10px) rotate(-5deg); }
        }

        @keyframes float-delayed {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(20px) rotate(-5deg); }
            75% { transform: translateY(-10px) rotate(5deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.05); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        /* Main Container Glow Effect */
        .main-container {
            position: relative;
            z-index: 2;
            animation: float 6s ease-in-out infinite;
        }

        /* Glass Morphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #8B5CF6 0%, #A855F7 50%, #7C3AED 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
        }

        /* Hover Effects */
        .hover-lift {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.15);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            border-radius: 10px;
        }

        /* RTL Support */
        [dir="rtl"] .rtl-flip {
            transform: scaleX(-1);
        }

        [dir="rtl"] .text-left-rtl {
            text-align: right;
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #0a0a0a 0%, #1a0a05 50%, #0d0d0d 100%);
            }
            
            body::before {
                background-image:
                    radial-gradient(circle at 20% 80%, rgba(139, 92, 246, 0.08) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.06) 0%, transparent 50%),
                    radial-gradient(circle at 40% 40%, rgba(139, 92, 246, 0.04) 0%, transparent 50%);
            }

            .glass-card {
                background: rgba(22, 22, 21, 0.95);
                border-color: rgba(255, 255, 255, 0.05);
            }
            
            .stat-card {
                background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(124, 58, 237, 0.05));
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
        }

        /* Button Styles */
        .btn-primary-custom {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .btn-outline-custom {
            border: 1px solid rgba(139, 92, 246, 0.3);
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: rgba(139, 92, 246, 0.1);
            border-color: #8B5CF6;
            transform: translateY(-2px);
        }

        /* Stats Card Animation */
        .stat-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .stat-card:hover {
            transform: translateY(-5px) scale(1.02);
        }
    </style>
    @endif

    <!-- Language Switch Script -->
    <script>
        function switchLanguage(locale) {
            fetch(`/lang/${locale}`).then(() => window.location.reload());
        }
    </script>
</head>

    <div class="flex items-center justify-center w-full transition-all duration-1000 lg:grow z-10 main-container">
        <main class="flex max-w-[360px] w-full flex-col-reverse lg:max-w-5xl lg:flex-row rounded-3xl overflow-hidden shadow-2xl">

            <!-- Left Side - Content -->
            <div class="flex-1 p-6 pb-12 lg:p-12 bg-white dark:bg-[#161615] backdrop-blur-sm relative group">
                <!-- Decorative Corner -->
                <div class="absolute top-0 left-0 w-20 h-20 bg-gradient-to-br from-[#F53003]/10 to-transparent rounded-br-3xl"></div>

                <div class="relative z-10">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#F53003]/10 dark:bg-[#FF750F]/10 rounded-full mb-6 animate-pulse">
                        <i class="fas fa-rocket text-[#F53003] dark:text-[#FF750F] text-xs"></i>
                        <span class="text-xs font-semibold text-[#F53003] dark:text-[#FF750F] tracking-wide">{{ __('welcome_badge') }}</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-4xl lg:text-5xl font-bold mb-4 leading-tight">
                        {{ __('welcome_title') }}
                        <span class="gradient-text block text-3xl lg:text-4xl mt-2">Feeri App</span>
                    </h1>

                    <!-- Description -->
                    <p class="text-[#706f6c] dark:text-[#A1A09A] mb-6 leading-relaxed text-base">
                        {{ __('welcome_description') }}
                    </p>

                    <!-- Stats Row -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="stat-card bg-gradient-to-br from-orange-50 to-red-50 dark:from-[#2a1508] dark:to-[#1a0a05] rounded-2xl p-4 text-center">
                            <i class="fas fa-users text-2xl text-[#F53003] mb-2"></i>
                            <h3 class="text-2xl font-bold text-[#1b1b18] dark:text-white">50K+</h3>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">{{ __('active_users') }}</p>
                        </div>
                        <div class="stat-card bg-gradient-to-br from-orange-50 to-red-50 dark:from-[#2a1508] dark:to-[#1a0a05] rounded-2xl p-4 text-center">
                            <i class="fas fa-car-side text-2xl text-[#F53003] mb-2"></i>
                            <h3 class="text-2xl font-bold text-[#1b1b18] dark:text-white">10K+</h3>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">{{ __('daily_rides') }}</p>
                        </div>
                    </div>

                    <!-- Feature List -->
                    <div class="space-y-3 mb-8">
                        <div class="flex items-center gap-3 py-2 group/item">
                            <div class="w-8 h-8 rounded-full bg-[#F53003]/10 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                <i class="fas fa-bolt text-[#F53003] text-sm"></i>
                            </div>
                            <span class="text-sm font-medium">{{ __('feature_fast') }}</span>
                        </div>
                        <div class="flex items-center gap-3 py-2 group/item">
                            <div class="w-8 h-8 rounded-full bg-[#F53003]/10 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                <i class="fas fa-shield-alt text-[#F53003] text-sm"></i>
                            </div>
                            <span class="text-sm font-medium">{{ __('feature_safe') }}</span>
                        </div>
                        <div class="flex items-center gap-3 py-2 group/item">
                            <div class="w-8 h-8 rounded-full bg-[#F53003]/10 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                <i class="fas fa-clock text-[#F53003] text-sm"></i>
                            </div>
                            <span class="text-sm font-medium">{{ __('feature_24_7') }}</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap gap-3">
                        <a href="#" class="btn-primary-custom inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-white font-semibold">
                            <i class="fas fa-play-circle"></i>
                            <span>{{ __('get_started') }}</span>
                        </a>
                        <a href="#" class="btn-outline-custom inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-[#1b1b18] dark:text-white font-semibold">
                            <i class="fas fa-info-circle"></i>
                            <span>{{ __('learn_more') }}</span>
                        </a>
                    </div>

                    <!-- Trust Badge -->
                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <div class="flex items-center justify-center gap-4">
                            <i class="fab fa-google text-gray-400 text-xl hover:text-[#F53003] transition-colors cursor-pointer"></i>
                            <i class="fab fa-apple text-gray-400 text-xl hover:text-[#F53003] transition-colors cursor-pointer"></i>
                            <i class="fab fa-facebook text-gray-400 text-xl hover:text-[#F53003] transition-colors cursor-pointer"></i>
                        </div>
                        <p class="text-xs text-center text-[#706f6c] mt-4">{{ __('trust_badge') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Illustration -->
            <div class="relative lg:w-[480px] bg-gradient-to-br from-[#FFF2F2] to-[#FFE5E5] dark:from-[#1a0a05] dark:to-[#0d0502] overflow-hidden group/illustration rounded-t-3xl lg:rounded-t-none lg:rounded-r-3xl">

                <!-- Animated Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#F53003]/5 via-transparent to-[#FF6B35]/5 animate-pulse"></div>

                <!-- Floating Elements -->
                <div class="absolute top-10 right-10 w-16 h-16 bg-[#F53003]/10 rounded-full blur-xl animate-float"></div>
                <div class="absolute bottom-20 left-10 w-24 h-24 bg-[#FF6B35]/10 rounded-full blur-xl animate-float-delayed"></div>

                <!-- Main SVG Illustration -->
                <div class="relative p-8 pt-12 lg:p-12">
                    {{-- FeeriApp Logo with Animation --}}
                    <svg class="w-full max-w-sm mx-auto transition-all duration-1000 transform hover:scale-105 cursor-pointer" viewBox="0 0 500 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="carGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#8B5CF6" />
                                <stop offset="100%" stop-color="#7C3AED" />
                            </linearGradient>
                        </defs>

                        <!-- النص فوق السيارة -->
                        <text x="250" y="30" text-anchor="middle" fill="url(#carGrad)" font-family="Arial, Helvetica, sans-serif" font-size="24" font-weight="bold" letter-spacing="6">
                            FEERI APP
                        </text>

                        <!-- خط فاصل -->
                        <path d="M150 38 L350 38" stroke="url(#carGrad)" stroke-width="2" stroke-linecap="round" />

                        <!-- هيكل السيارة السفلي -->
                        <path d="M80 75 L420 75" stroke="url(#carGrad)" stroke-width="6" stroke-linecap="round" />

                        <!-- جسم السيارة العلوي -->
                        <path d="M120 75 L140 45 L360 45 L380 75" stroke="url(#carGrad)" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" fill="none" />

                        <!-- العجلات -->
                        <circle cx="160" cy="95" r="18" stroke="url(#carGrad)" stroke-width="5" fill="none" />
                        <circle cx="160" cy="95" r="7" fill="url(#carGrad)" />
                        <circle cx="340" cy="95" r="18" stroke="url(#carGrad)" stroke-width="5" fill="none" />
                        <circle cx="340" cy="95" r="7" fill="url(#carGrad)" />

                        <!-- الزجاج الأمامي -->
                        <path d="M150 50 L168 50 L168 70 L150 70 Z" fill="url(#carGrad)" opacity="0.25" />

                        <!-- الزجاج الخلفي -->
                        <path d="M332 50 L350 50 L350 70 L332 70 Z" fill="url(#carGrad)" opacity="0.25" />
                    </svg>

                    <!-- Decorative Car Icon -->
                    <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-gradient-to-br from-[#F53003]/20 to-[#FF6B35]/20 rounded-full blur-2xl"></div>
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-gradient-to-bl from-[#F53003]/15 to-[#FF8C42]/15 rounded-full blur-2xl"></div>
                </div>

                <!-- Bottom Wave Decoration -->
                <div class="absolute bottom-0 left-0 right-0 h-2 bg-gradient-to-r from-[#F53003] via-[#FF6B35] to-[#F53003] opacity-75"></div>
            </div>
        </main>
    </div>

    @if (Route::has('login'))
    <div class="h-14 hidden lg:block"></div>
    @endif

    <!-- Footer -->
    <footer class="mt-12 text-center text-sm text-[#706f6c] dark:text-[#A1A09A] z-10">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'FeeriApp') }}. {{ __('all_rights_reserved') }}</p>
    </footer>

    <style>
        @keyframes animate-float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-20px) rotate(5deg);
            }

            75% {
                transform: translateY(10px) rotate(-5deg);
            }
        }

        @keyframes animate-float-delayed {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(20px) rotate(-5deg);
            }

            75% {
                transform: translateY(-10px) rotate(5deg);
            }
        }

        .animate-float {
            animation: animate-float 6s ease-in-out infinite;
        }

        .animate-float-delayed {
            animation: animate-float-delayed 7s ease-in-out infinite;
        }
    </style>
</body>

</html>