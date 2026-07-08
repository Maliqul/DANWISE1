<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Community Panel') - Danwise</title>
    <!-- Tailwind CSS -->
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
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.5; }
            100% { transform: scale(0.95); opacity: 1; }
        }
        .glow-red {
            animation: pulse-ring 2s infinite ease-in-out;
        }
    </style>
</head>
<body class="text-gray-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 sidebar-light text-gray-700 flex flex-col z-20">
            <!-- Brand / Logo Danwise -->
            <div class="p-5 border-b border-gray-100 bg-white">
                <div class="flex items-center gap-3 mb-4">
                    <!-- Logo burung hantu Danwise -->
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
                        <span class="text-[10px] text-red-600 font-bold tracking-wider uppercase">Community Portal</span>
                    </div>
                </div>

                <!-- Active Community Badge -->
                <div class="bg-gray-50 rounded-xl p-3 border border-gray-200 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-bold text-sm shadow-sm overflow-hidden border border-red-200">
                        @if(isset($komunitas) && $komunitas->logo)
                            <img src="{{ asset('storage/' . $komunitas->logo) }}" alt="Logo" class="w-full h-full object-cover rounded-lg">
                        @else
                            {{ substr($komunitas->nama_komunitas ?? 'C', 0, 1) }}
                        @endif
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-[10px] font-bold text-red-500 uppercase tracking-wider leading-none">Komunitas Aktif</p>
                        <p class="text-sm font-bold text-gray-800 truncate mt-1">{{ $komunitas->nama_komunitas ?? 'Community' }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto bg-white">
                <a href="{{ route('komunitas.overview') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('komunitas.overview') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-chart-pie mr-3 text-lg {{ request()->routeIs('komunitas.overview') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Overview</span>
                </a>
                
                <a href="{{ route('komunitas.profile') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('komunitas.profile') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-id-card mr-3 text-lg {{ request()->routeIs('komunitas.profile') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Community Profile</span>
                </a>
                
                <a href="{{ route('komunitas.seller_approval') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('komunitas.seller_approval') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-user-check mr-3 text-lg {{ request()->routeIs('komunitas.seller_approval') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Seller Approval</span>
                </a>
                
                <a href="{{ route('komunitas.product_monitoring') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('komunitas.product_monitoring') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-boxes-stacked mr-3 text-lg {{ request()->routeIs('komunitas.product_monitoring') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Product Monitoring</span>
                </a>
                
                <a href="{{ route('komunitas.help_center') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('komunitas.help_center') ? 'bg-red-50 text-red-700 font-bold shadow-sm border border-red-100' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <i class="fas fa-circle-question mr-3 text-lg {{ request()->routeIs('komunitas.help_center') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i> 
                    <span>Help Center</span>
                </a>
            </nav>

            <!-- Bottom Profile & Logout -->
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold flex-shrink-0 border border-red-200">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="truncate">
                            <p class="font-bold text-gray-800 text-sm leading-tight truncate">{{ Auth::user()->name ?? 'User' }}</p>
                            <span class="text-[11px] text-gray-500 font-semibold uppercase tracking-wider">Community</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="w-9 h-9 rounded-lg bg-white border border-gray-200 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-gray-500 flex items-center justify-center transition-all shadow-sm" title="Logout">
                            <i class="fas fa-power-off"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Panel Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header Panel -->
            <header class="glass-header h-16 px-8 flex items-center justify-between sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <h2 class="text-lg font-bold text-gray-900">@yield('page-title', 'Overview')</h2>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-xs text-gray-600 font-medium bg-white border border-gray-200 px-3 py-1.5 rounded-lg shadow-sm">
                        <i class="far fa-calendar-alt text-red-600 mr-1.5"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}
                    </span>
                </div>
            </header>

            <!-- Page Specific Content -->
            <main class="flex-1 p-8 overflow-y-auto">
                <!-- Alerts / Sessions -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 flex items-center gap-3 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="text-sm font-bold">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 flex items-center gap-3 shadow-sm">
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
</body>
</html>
