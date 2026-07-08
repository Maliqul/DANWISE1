<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Danwise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
        .sidebar-light {
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
        }
        .glass-header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }
        /* Custom Scrollbar for sidebar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="text-gray-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 sidebar-light text-gray-700 flex flex-col z-20">
            <!-- Brand / Logo Danwise -->
            <div class="p-5 border-b border-gray-100 bg-white">
                <div class="flex items-center gap-3">
                    <!-- Logo burung hantu Danwise (SVG inline) -->
                    <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center flex-shrink-0">
                        <svg viewBox="0 0 100 100" width="28" height="28" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#dc2626" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="50" cy="50" r="44" stroke-width="2.5" stroke="#fca5a5"/>
                            <ellipse cx="50" cy="58" rx="19" ry="22" stroke-width="2.5" fill="#fef2f2"/>
                            <ellipse cx="50" cy="37" rx="15" ry="13" stroke-width="2.5" fill="#fef2f2"/>
                            <circle cx="43.5" cy="35" r="4.5" stroke-width="2"/><circle cx="43.5" cy="35" r="2" fill="#dc2626" stroke="none"/>
                            <circle cx="56.5" cy="35" r="4.5" stroke-width="2"/><circle cx="56.5" cy="35" r="2" fill="#dc2626" stroke="none"/>
                            <path d="M47 41 L50 44 L53 41" stroke-width="2"/>
                            <polygon points="50,18 51.4,22 55.5,22 52.2,24.5 53.5,28.5 50,26 46.5,28.5 47.8,24.5 44.5,22 48.6,22" fill="#dc2626" stroke="none"/>
                            <path d="M31 57 Q23 51 26 44 Q33 50 38 55" stroke-width="2" fill="#fef2f2"/>
                            <path d="M69 57 Q77 51 74 44 Q67 50 62 55" stroke-width="2" fill="#fef2f2"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-black text-base tracking-widest uppercase leading-tight text-gray-900">DANWISE</h1>
                        <span class="text-[10px] text-red-600 font-bold tracking-wider uppercase">Admin Portal</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto bg-white">
                <a href="{{ route('dashboard.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.index') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-chart-line mr-3 text-lg {{ request()->routeIs('dashboard.index') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Dashboard</span>
                </a>
                
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('dashboard.users.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.users.*') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-users mr-3 text-lg {{ request()->routeIs('dashboard.users.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Users</span>
                </a>
                @endif
                
                <a href="{{ route('dashboard.tokos.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.tokos.*') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-store mr-3 text-lg {{ request()->routeIs('dashboard.tokos.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Tokos</span>
                </a>
                
                <a href="{{ route('dashboard.barangs.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.barangs.*') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-box mr-3 text-lg {{ request()->routeIs('dashboard.barangs.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Barangs</span>
                </a>
                
                <a href="{{ route('dashboard.transaksis.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.transaksis.*') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-receipt mr-3 text-lg {{ request()->routeIs('dashboard.transaksis.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Transaksis</span>
                </a>

                <a href="{{ route('dashboard.laporan.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.laporan.*') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-file-lines mr-3 text-lg {{ request()->routeIs('dashboard.laporan.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Laporan LPJ</span>
                </a>
                
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('dashboard.komunitas.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.komunitas.*') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-comments-pie mr-3 text-lg {{ request()->routeIs('dashboard.komunitas.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Komunitas</span>
                </a>
                @endif
            </nav>

            <!-- Bottom Profile / Logout -->
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold flex-shrink-0 border border-red-200">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="truncate">
                            <p class="font-bold text-gray-800 text-sm leading-tight truncate">{{ Auth::user()->name ?? 'User' }}</p>
                            <span class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</span>
                        </div>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" title="Logout" 
                                class="w-9 h-9 rounded-lg bg-white border border-gray-200 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-gray-500 flex items-center justify-center transition-all shadow-sm">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
            <!-- Header -->
            <header class="glass-header sticky top-0 z-10 flex items-center justify-between px-8 py-5 shadow-sm">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Danwise Management Platform</p>
                </div>
                
                <!-- Date/Time Display -->
                <div class="hidden sm:flex items-center gap-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-xl px-4 py-2 shadow-sm">
                    <i class="far fa-calendar-alt text-red-600"></i>
                    <span class="font-medium">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-8">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-3" role="alert">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="text-sm font-bold">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-3" role="alert">
                        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-700 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>
                        <span class="text-sm font-bold">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="transition-all duration-300">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Auto-hide alert with smooth fade
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'all 0.5s ease-out';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 500);
            });
        }, 4000);
    </script>
</body>
</html>
