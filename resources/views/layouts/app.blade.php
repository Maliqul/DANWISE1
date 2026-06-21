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
            background-color: #fcf8f8;
        }
        .sidebar-gradient {
            background: linear-gradient(180deg, #991b1b 0%, #7f1d1d 100%);
        }
        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(239, 68, 68, 0.1);
        }
    </style>
</head>
<body class="text-gray-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 sidebar-gradient text-white flex flex-col shadow-2xl z-20">
            <!-- Brand -->
            <div class="p-6 border-b border-red-700/50 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white text-red-700 flex items-center justify-center font-bold text-xl shadow-lg">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight tracking-tight">Danwise</h1>
                    <span class="text-xs text-red-200/80 tracking-widest uppercase">Admin Portal</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <a href="{{ route('dashboard.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.index') ? 'bg-white text-red-800 font-semibold shadow-lg shadow-red-900/20' : 'text-red-100 hover:bg-white/10' }}">
                    <i class="fas fa-chart-line mr-3 text-lg {{ request()->routeIs('dashboard.index') ? 'text-red-700' : 'text-red-200 group-hover:text-white' }}"></i> 
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('dashboard.users.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.users.*') ? 'bg-white text-red-800 font-semibold shadow-lg shadow-red-900/20' : 'text-red-100 hover:bg-white/10' }}">
                    <i class="fas fa-users mr-3 text-lg {{ request()->routeIs('dashboard.users.*') ? 'text-red-700' : 'text-red-200 group-hover:text-white' }}"></i> 
                    <span>Users</span>
                </a>
                
                <a href="{{ route('dashboard.tokos.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.tokos.*') ? 'bg-white text-red-800 font-semibold shadow-lg shadow-red-900/20' : 'text-red-100 hover:bg-white/10' }}">
                    <i class="fas fa-store mr-3 text-lg {{ request()->routeIs('dashboard.tokos.*') ? 'text-red-700' : 'text-red-200 group-hover:text-white' }}"></i> 
                    <span>Tokos</span>
                </a>
                
                <a href="{{ route('dashboard.barangs.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.barangs.*') ? 'bg-white text-red-800 font-semibold shadow-lg shadow-red-900/20' : 'text-red-100 hover:bg-white/10' }}">
                    <i class="fas fa-box mr-3 text-lg {{ request()->routeIs('dashboard.barangs.*') ? 'text-red-700' : 'text-red-200 group-hover:text-white' }}"></i> 
                    <span>Barangs</span>
                </a>
                
                <a href="{{ route('dashboard.transaksis.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.transaksis.*') ? 'bg-white text-red-800 font-semibold shadow-lg shadow-red-900/20' : 'text-red-100 hover:bg-white/10' }}">
                    <i class="fas fa-receipt mr-3 text-lg {{ request()->routeIs('dashboard.transaksis.*') ? 'text-red-700' : 'text-red-200 group-hover:text-white' }}"></i> 
                    <span>Transaksis</span>
                </a>
                
                <a href="{{ route('dashboard.komunitas.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.komunitas.*') ? 'bg-white text-red-800 font-semibold shadow-lg shadow-red-900/20' : 'text-red-100 hover:bg-white/10' }}">
                    <i class="fas fa-comments-pie mr-3 text-lg {{ request()->routeIs('dashboard.komunitas.*') ? 'text-red-700' : 'text-red-200 group-hover:text-white' }}"></i> 
                    <span>Komunitas</span>
                </a>
            </nav>

            <!-- Bottom Profile / Logout -->
            <div class="p-4 border-t border-red-700/50 bg-red-950/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 overflow-hidden">
                        <div class="w-8 h-8 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold flex-shrink-0">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="truncate text-sm">
                            <p class="font-semibold text-white leading-none truncate">{{ Auth::user()->name ?? 'Admin User' }}</p>
                            <span class="text-xs text-red-300">Administrator</span>
                        </div>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" title="Logout" 
                                class="w-8 h-8 rounded-lg bg-red-700/50 hover:bg-white hover:text-red-800 text-white flex items-center justify-center transition-all">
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
                <div class="hidden sm:flex items-center gap-2 text-sm text-gray-600 bg-white border border-gray-100 rounded-xl px-4 py-2 shadow-sm">
                    <i class="far fa-calendar-alt text-red-600"></i>
                    <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-8">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl mb-6 shadow-sm flex items-center gap-3" role="alert">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl mb-6 shadow-sm flex items-center gap-3" role="alert">
                        <div class="w-8 h-8 rounded-xl bg-red-100 text-red-700 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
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
