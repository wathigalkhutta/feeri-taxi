@extends('layouts.base')

@section('content')
<div class="container-fluid p-0">
    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary shadow-lg mb-4">
        <div class="container-fluid px-4">
            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="fas fa-car-side fa-lg me-2"></i>
                <span class="d-none d-md-inline">FeeriTaxi Admin</span>
                <span class="d-inline d-md-none">FeeriTaxi</span>
            </a>

            <!-- Menu Button (Hamburger) -->
            <button id="menuButton" class="btn btn-link text-white d-flex align-items-center gap-2 p-2 rounded-3 ms-auto me-3" 
                    style="background: rgba(255,255,255,0.1); backdrop-filter: blur(5px); transition: all 0.3s ease;">
                <i class="fas fa-bars fs-5"></i>
                <span class="fw-semibold small d-none d-sm-inline">{{ __('Menu') }}</span>
            </button>

            <!-- الجزء الأيمن: Language Switcher + Notifications (ثابتة خارج القائمة) -->
            <div class="d-flex align-items-center gap-2">
                <!-- Modern Language Switch -->
                <div class="dropdown">
                    <button class="btn btn-light rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" 
                            type="button" data-bs-toggle="dropdown" aria-expanded="false"
                            style="background: rgba(255,255,255,0.95); border: none;">
                        @if(app()->getLocale() == 'ar')
                            <span class="fs-5">🇸🇦</span>
                            <span class="fw-semibold text-dark d-none d-sm-inline">عربي</span>
                        @else
                            <span class="fs-5">🇬🇧</span>
                            <span class="fw-semibold text-dark d-none d-sm-inline">English</span>
                        @endif
                        <i class="fas fa-chevron-down text-muted ms-1 fs-10"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2">
                        <li><a class="dropdown-item py-2 px-4 rounded-2" href="{{ route('lang.switch', 'en') }}">🇬🇧 English</a></li>
                        <li><a class="dropdown-item py-2 px-4 rounded-2" href="{{ route('lang.switch', 'ar') }}">🇸🇦 العربية</a></li>
                    </ul>
                </div>

                <!-- Notifications Button -->
                <div class="dropdown">
                    <button class="btn btn-light rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm position-relative"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false"
                            style="background: rgba(255,255,255,0.95); border: none;">
                        <i class="fas fa-bell text-primary fs-5"></i>
                        <span class="fw-semibold text-dark d-none d-sm-inline">{{ __('Notifications') }}</span>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-0" style="width: 320px;">
                        <div class="p-3 border-bottom bg-light rounded-top-3">
                            <h6 class="mb-0 fw-bold">{{ __('Notifications') }}</h6>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="#" class="list-group-item list-group-item-action border-0 px-3 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-success rounded-circle p-2"></div>
                                    <div>
                                        <small class="fw-semibold">New user registered</small>
                                        <small class="text-muted d-block">5 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action border-0 px-3 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-warning rounded-circle p-2"></div>
                                    <div>
                                        <small class="fw-semibold">Payment received</small>
                                        <small class="text-muted d-block">1 hour ago</small>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action border-0 px-3 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-info rounded-circle p-2"></div>
                                    <div>
                                        <small class="fw-semibold">New complaint filed</small>
                                        <small class="text-muted d-block">2 hours ago</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="p-2 text-center border-top">
                            <a href="{{ route('notifications.index') }}" class="small text-decoration-none">{{ __('View all') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- القائمة المنسدلة الكبيرة (Overlay Menu) - نفس تصميم React -->
    <div id="overlayMenu" class="position-fixed top-0 start-0 w-100 h-100 z-1050" 
         style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: none; opacity: 0; transition: opacity 0.3s ease;">
        
        <!-- Close Button -->
        <button id="closeMenuBtn" class="btn btn-link text-white position-absolute top-0 end-0 m-4 m-md-5 fs-1" style="z-index: 1060;">
            <i class="fas fa-times"></i>
        </button>

        <!-- Container -->
        <div class="container h-100 d-flex flex-column justify-content-center align-items-center position-relative">
            <!-- Title -->
            <div class="text-center mb-5">
                <div class="mb-4">
                    <i class="fas fa-car-side fa-4x text-white opacity-75"></i>
                </div>
                <h2 class="text-white fw-bold display-5 mb-2">{{ __('Feeri App') }}</h2>
                <p class="text-white-50">{{ __('Choose a section to manage') }}</p>
                <div class="w-50 mx-auto mt-3">
                    <div class="bg-white/20 rounded-pill" style="height: 2px;"></div>
                </div>
            </div>

            <!-- Menu Items Grid -->
            <div class="row g-3 g-md-4 justify-content-center max-width-900 mx-auto" style="max-width: 900px;">
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none menu-item" data-url="{{ route('dashboard') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-chart-line fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Dashboard') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('users.index') }}" class="text-decoration-none menu-item" data-url="{{ route('users.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-users fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Users') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('drivers.index') }}" class="text-decoration-none menu-item" data-url="{{ route('drivers.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-id-card fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Drivers') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('rides.index') }}" class="text-decoration-none menu-item" data-url="{{ route('rides.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-route fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Rides') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('complaints.index') }}" class="text-decoration-none menu-item" data-url="{{ route('complaints.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-exclamation-circle fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Complaints') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('pricing.index') }}" class="text-decoration-none menu-item" data-url="{{ route('pricing.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-tags fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Pricing') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('payments.index') }}" class="text-decoration-none menu-item" data-url="{{ route('payments.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-credit-card fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Payments') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('notifications.index') }}" class="text-decoration-none menu-item" data-url="{{ route('notifications.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-bell fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Notifications') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('reports.index') }}" class="text-decoration-none menu-item" data-url="{{ route('reports.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-chart-bar fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Reports') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('support.index') }}" class="text-decoration-none menu-item" data-url="{{ route('support.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-headset fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Support') }}</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('settings.index') }}" class="text-decoration-none menu-item" data-url="{{ route('settings.index') }}">
                        <div class="glass-card p-4 text-center rounded-4 hover-lift">
                            <i class="fas fa-cog fa-2x text-white mb-3"></i>
                            <h6 class="text-white mb-0 fw-semibold">{{ __('Settings') }}</h6>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="px-3 px-lg-4">
        @yield('page-content')
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* Glass Card Effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }

    .glass-card:hover {
        transform: translateY(-8px) scale(1.02);
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.3);
    }

    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Menu Button Hover */
    #menuButton:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        transform: scale(1.02);
    }

    /* Active menu item */
    .menu-item.active .glass-card {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    }

    .z-1050 {
        z-index: 1050;
    }

    .fs-10 {
        font-size: 0.625rem;
    }

    /* Dropdown animations */
    .dropdown-menu {
        animation: fadeInDown 0.2s ease-out;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .glass-card {
            padding: 1rem !important;
        }
        
        .glass-card i {
            font-size: 1.25rem !important;
            margin-bottom: 0.5rem !important;
        }
        
        .glass-card h6 {
            font-size: 0.75rem;
        }
    }
</style>

<script>
    // Menu Elements
    const menuButton = document.getElementById('menuButton');
    const overlayMenu = document.getElementById('overlayMenu');
    const closeMenuBtn = document.getElementById('closeMenuBtn');

    // فتح القائمة
    function openMenu() {
        if (overlayMenu) {
            overlayMenu.style.display = 'flex';
            setTimeout(() => {
                overlayMenu.style.opacity = '1';
            }, 10);
            document.body.style.overflow = 'hidden';
        }
    }

    // إغلاق القائمة
    function closeMenu() {
        if (overlayMenu) {
            overlayMenu.style.opacity = '0';
            setTimeout(() => {
                overlayMenu.style.display = 'none';
            }, 300);
            document.body.style.overflow = '';
        }
    }

    // Event Listeners
    if (menuButton) {
        menuButton.addEventListener('click', openMenu);
    }

    if (closeMenuBtn) {
        closeMenuBtn.addEventListener('click', closeMenu);
    }

    // Close menu when clicking on overlay background
    if (overlayMenu) {
        overlayMenu.addEventListener('click', function(e) {
            if (e.target === overlayMenu) {
                closeMenu();
            }
        });
    }

    // Close menu on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlayMenu && overlayMenu.style.display === 'flex') {
            closeMenu();
        }
    });

    // Highlight active menu item based on current URL
    const currentPath = window.location.pathname;
    document.querySelectorAll('.menu-item').forEach(item => {
        const href = item.getAttribute('href');
        if (href && currentPath === href) {
            item.classList.add('active');
        }
    });
</script>
@endsection