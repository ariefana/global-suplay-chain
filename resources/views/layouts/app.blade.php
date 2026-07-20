<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Monitor Risiko Rantai Pasok Global') - Global Risk Monitor</title>

    <!-- Meta Tags for SEO -->
    <meta name="description" content="Platform Monitoring Risiko Rantai Pasok Global Berbasis Multi-API. Mengintegrasikan peta cuaca ekstrem, risiko geopolitik, dampak kurs, dan kemacetan pelabuhan secara real-time.">
    <meta name="robots" content="index, follow">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet.js Map Library -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
        }
        /* Custom Leaflet Map styling to fit our dark premium theme */
        .leaflet-container {
            background: #09090b !important;
        }
        .leaflet-bar a {
            background-color: #18181b !important;
            border-color: #27272a !important;
            color: #f4f4f5 !important;
        }
        .leaflet-bar a:hover {
            background-color: #27272a !important;
            color: #ffffff !important;
        }
        /* Dark popup theme */
        .leaflet-popup-content-wrapper {
            background: #18181b !important;
            color: #f4f4f5 !important;
            border: 1px solid #3f3f46 !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5) !important;
            border-radius: 0.75rem !important;
        }
        .leaflet-popup-tip {
            background: #18181b !important;
            border: 1px solid #3f3f46 !important;
        }

        /* Collapsible Sidebar Styles */
        .sidebar-transition {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Desktop Collapsed State */
        @media (min-width: 768px) {
            aside.collapsed {
                width: 5rem !important; /* w-20 */
            }
            aside.collapsed .sidebar-text {
                display: none;
            }
            aside.collapsed .sidebar-logo-info {
                gap: 0;
            }
            aside.collapsed nav p {
                display: none; /* Hide navigation headers */
            }
            aside.collapsed nav a span {
                display: none; /* Hide link text */
            }
            aside.collapsed nav a {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            aside.collapsed nav a .ml-auto {
                display: none; /* Hide badges/pulse dots */
            }
            aside.collapsed .system-health-text {
                display: none;
            }
            aside.collapsed .system-health-card {
                align-items: center;
                justify-content: center;
                padding: 0.75rem 0;
            }
            aside.collapsed #sidebar-toggle-icon {
                transform: rotate(180deg);
            }
        }

        /* Mobile Collapsed State (Off-canvas) */
        @media (max-width: 767px) {
            aside {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                height: 100vh;
                transform: translateX(-100%);
            }
            aside.mobile-show {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="h-full overflow-hidden flex flex-col md:flex-row">
    
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-zinc-950 border-b md:border-b-0 md:border-r border-zinc-800 flex flex-col shrink-0 z-30 sidebar-transition">
        <!-- Logo Header -->
        <div class="h-16 px-6 border-b border-zinc-800 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 sidebar-logo-info overflow-hidden">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-amber-500 to-rose-600 flex items-center justify-center shadow-lg shadow-rose-950/20 shrink-0">
                    <i data-lucide="ship" class="w-5 h-5 text-white"></i>
                </div>
                <div class="sidebar-text truncate">
                    <h1 class="text-sm font-bold tracking-tight bg-gradient-to-r from-zinc-100 to-zinc-400 bg-clip-text text-transparent">GLOBAL RISK</h1>
                    <p class="text-[10px] text-zinc-500 font-medium tracking-widest uppercase">Supply Chain Monitor</p>
                </div>
            </div>
            <!-- Toggle Sidebar Button (Desktop & Mobile) -->
            <button id="sidebar-toggle-btn" class="text-zinc-400 hover:text-zinc-100 p-1.5 rounded-lg hover:bg-zinc-900 transition">
                <i id="sidebar-toggle-icon" data-lucide="chevron-left" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <p class="px-3 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-2">Risiko Logistik</p>
            
            <a href="{{ route('weather.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ Route::is('weather.index') ? 'bg-zinc-900 text-amber-500 shadow-inner' : 'text-zinc-400 hover:bg-zinc-900/50 hover:text-zinc-100' }}">
                <i data-lucide="cloud-lightning" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Peta Cuaca Dunia</span>
                <span class="ml-auto w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
            </a>

            <a href="{{ route('country-risk.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ Route::is('country-risk.index') ? 'bg-zinc-900 text-amber-500 shadow-inner' : 'text-zinc-400 hover:bg-zinc-900/50 hover:text-zinc-100' }}">
                <i data-lucide="globe-2" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Risiko Negara</span>
                {{-- <span class="ml-auto text-[10px] bg-zinc-800 text-zinc-400 px-1.5 py-0.5 rounded font-mono">Fase 2</span> --}}
            </a>

            <a href="{{ route('currency.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ Route::is('currency.index') ? 'bg-zinc-900 text-amber-500 shadow-inner' : 'text-zinc-400 hover:bg-zinc-900/50 hover:text-zinc-100' }}">
                <i data-lucide="coins" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Dampak Mata Uang</span>
                {{-- <span class="ml-auto text-[10px] bg-zinc-800 text-zinc-400 px-1.5 py-0.5 rounded font-mono">Fase 2</span> --}}
            </a>

            <a href="{{ route('ports.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ Route::is('ports.index') ? 'bg-zinc-900 text-amber-500 shadow-inner' : 'text-zinc-400 hover:bg-zinc-900/50 hover:text-zinc-100' }}">
                <i data-lucide="anchor" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Pelabuhan Global</span>
                {{-- <span class="ml-auto text-[10px] bg-zinc-800 text-zinc-400 px-1.5 py-0.5 rounded font-mono">Fase 3</span> --}}
            </a>

            <div class="pt-6">
                <p class="px-3 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-2">Mitigasi</p>
                <a href="{{ route('alerts.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ Route::is('alerts.index') ? 'bg-zinc-900 text-amber-500 shadow-inner' : 'text-zinc-400 hover:bg-zinc-900/50 hover:text-zinc-100' }}">
                    <i data-lucide="terminal" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                    <span>Pusat Keputusan</span>
                </a>
            </div>

            @auth
            <div class="pt-6 border-t border-zinc-900">
                <p class="px-3 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-2">Administrasi</p>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ Route::is('admin.dashboard') ? 'bg-zinc-900 text-amber-500 shadow-inner' : 'text-zinc-400 hover:bg-zinc-900/50 hover:text-zinc-100' }}">
                    <i data-lucide="settings" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                    <span>Admin Dashboard</span>
                </a>
            </div>
            @endauth
        </nav>

        <!-- System Health Footer -->
        <div class="p-4 border-t border-zinc-800 bg-zinc-950/80 shrink-0">
            <div class="bg-zinc-900/80 rounded-xl p-3 border border-zinc-800/80 flex flex-col gap-2 system-health-card">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/50 shrink-0"></span>
                    <span class="text-[11px] font-semibold text-zinc-300 system-health-text">Sistem Berjalan Normal</span>
                </div>
                <div class="text-[10px] text-zinc-500 system-health-text">
                    Konektivitas API: 100% aktif<br>
                    Data Terakhir: Live API Mode
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-zinc-900">
        <!-- Header -->
        <header class="h-16 border-b border-zinc-800 px-6 flex items-center justify-between shrink-0 bg-zinc-950">
            <div class="flex items-center gap-3">
                <button id="mobile-toggle-btn" class="md:hidden text-zinc-400 hover:text-zinc-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h2 class="text-sm font-bold text-zinc-200">@yield('page_title', 'Dashboard')</h2>
            </div>
            
            <!-- User Status / Notifications -->
            <div class="flex items-center gap-4">
                <!-- Active Alerts Badge -->
                <div class="relative cursor-pointer hover:bg-zinc-900 p-1.5 rounded-lg transition">
                    <i data-lucide="bell" class="w-4 h-4 text-zinc-400 hover:text-zinc-200"></i>
                    <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-500"></span>
                </div>
                
                <div class="h-8 w-px bg-zinc-800"></div>

                <!-- User Profile / Auth Status -->
                @auth
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 border border-blue-400 flex items-center justify-center text-xs font-semibold text-white">
                                AD
                            </div>
                            <span class="hidden sm:inline text-xs font-medium text-zinc-400">Administrator</span>
                        </div>
                        <div class="h-6 w-px bg-zinc-800"></div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-rose-500 hover:text-rose-400 font-bold font-sans cursor-pointer bg-transparent border-0 p-0">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-zinc-600 to-zinc-800 border border-zinc-700 flex items-center justify-center text-xs font-semibold text-white">
                                GS
                            </div>
                            <span class="hidden sm:inline text-xs font-medium text-zinc-400">Guest</span>
                        </div>
                        <div class="h-6 w-px bg-zinc-800"></div>
                        <a href="{{ route('login') }}" class="text-xs text-blue-500 hover:text-blue-400 font-bold font-sans">
                            Masuk
                        </a>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Main View Container -->
        <main class="flex-1 overflow-hidden relative flex flex-col md:flex-row">
            @yield('content')
        </main>
    </div>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Collapsible Sidebar Navigation Logic
        const sidebar = document.querySelector('aside');
        const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
        const mobileToggleBtn = document.getElementById('mobile-toggle-btn');

        // Check local storage for persistent collapsed state
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        sidebarToggleBtn.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                // Mobile: hide sidebar
                sidebar.classList.remove('mobile-show');
            } else {
                // Desktop: toggle collapsed state
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
                // Trigger map resize if Leaflet is initialized on the page
                if (typeof map !== 'undefined' && map) {
                    setTimeout(() => {
                        map.invalidateSize();
                    }, 300);
                }
            }
        });

        if (mobileToggleBtn) {
            mobileToggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                sidebar.classList.toggle('mobile-show');
            });
        }

        // Close mobile sidebar when clicking outside of it
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 768 && sidebar.classList.contains('mobile-show')) {
                if (!sidebar.contains(e.target) && e.target !== mobileToggleBtn && !mobileToggleBtn.contains(e.target)) {
                    sidebar.classList.remove('mobile-show');
                }
            }
        });

        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
