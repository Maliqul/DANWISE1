<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Buyer') - Danwise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-600 text-white min-h-screen">
            <div class="p-4">
                <h1 class="text-2xl font-bold">Danwise Buyer</h1>
                <p class="text-blue-200 text-sm mt-1">Selamat datang, {{ Auth::user() ? Auth::user()->name : 'Guest' }}</p>
            </div>
            <nav class="mt-8">
                <a href="{{ route('buyer.dashboard') }}" class="flex items-center px-4 py-3 hover:bg-blue-700 {{ request()->routeIs('buyer.dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-home mr-3"></i> Dashboard
                </a>
                <a href="{{ route('buyer.tokos.index') }}" class="flex items-center px-4 py-3 hover:bg-blue-700 {{ request()->routeIs('buyer.tokos.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-store mr-3"></i> Toko
                </a>
                <a href="{{ route('buyer.products.index') }}" class="flex items-center px-4 py-3 hover:bg-blue-700 {{ request()->routeIs('buyer.products.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-box mr-3"></i> Produk
                </a>
                <a href="{{ route('buyer.cart.index') }}" class="flex items-center px-4 py-3 hover:bg-blue-700 {{ request()->routeIs('buyer.cart.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-shopping-cart mr-3"></i> Keranjang
                    @php
                        $userId = Auth::id();
                        $cartCount = $userId ? \App\Models\Cart::where('user_id', $userId)->sum('jumlah') : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('buyer.transactions.index') }}" class="flex items-center px-4 py-3 hover:bg-blue-700 {{ request()->routeIs('buyer.transactions.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-receipt mr-3"></i> Transaksi
                </a>
                <a href="{{ route('buyer.profile.show') }}" class="flex items-center px-4 py-3 hover:bg-blue-700 {{ request()->routeIs('buyer.profile.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-user mr-3"></i> Profil
                </a>
                @if(Auth::user())
                <form method="POST" action="{{ route('logout') }}" class="px-4 py-3">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-left hover:text-red-200">
                        <i class="fas fa-sign-out-alt mr-3"></i> Logout
                    </button>
                </form>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        @if(Auth::user())
                            <span class="text-sm text-gray-600">{{ Auth::user()->email }}</span>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                {{ ucfirst(Auth::user()->status) }}
                            </span>
                        @else
                            <span class="text-sm text-gray-600">Guest Mode (Testing)</span>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>

