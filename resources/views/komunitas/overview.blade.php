@extends('layouts.komunitas')

@section('title', 'Community Overview')
@section('page-title', 'Overview')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-red-800 to-red-600 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-xl font-extrabold">Welcome back, Community Officer!</h2>
            <p class="text-sm text-red-100/90 mt-1">Here is a quick summary of what is happening in your campus ecosystem today.</p>
        </div>
        <div class="bg-white/10 border border-white/20 px-4 py-2 rounded-xl text-xs font-semibold">
            <i class="fas fa-school mr-2"></i>{{ $komunitas->nama_komunitas }}
        </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card: Active Sellers -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-150 p-6 flex items-center justify-between hover:shadow-md transition-all">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Active Sellers</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalSellers }}</p>
                <span class="text-xs text-emerald-600 font-semibold flex items-center mt-1">
                    <i class="fas fa-circle-check mr-1"></i> Verified Members
                </span>
            </div>
            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
                <i class="fas fa-user-tag"></i>
            </div>
        </div>

        <!-- Card: Total Products -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-150 p-6 flex items-center justify-between hover:shadow-md transition-all">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Products</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalProducts }}</p>
                <span class="text-xs text-gray-500 font-semibold flex items-center mt-1">
                    <i class="fas fa-box-open mr-1"></i> Live in Marketplace
                </span>
            </div>
            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
                <i class="fas fa-boxes-packing"></i>
            </div>
        </div>

        <!-- Card: Low Stock Alerts -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-150 p-6 flex items-center justify-between hover:shadow-md transition-all">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Low Stock Alerts</p>
                <p class="text-3xl font-extrabold mt-2 {{ $lowStockAlerts > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $lowStockAlerts }}</p>
                <span class="text-xs font-semibold flex items-center mt-1 {{ $lowStockAlerts > 0 ? 'text-red-500' : 'text-gray-500' }}">
                    <i class="fas fa-circle-exclamation mr-1 {{ $lowStockAlerts > 0 ? 'glow-red' : '' }}"></i> 
                    {{ $lowStockAlerts > 0 ? 'Requires attention!' : 'Stock levels normal' }}
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl shadow-inner {{ $lowStockAlerts > 0 ? 'bg-red-100 text-red-600' : 'bg-gray-50 text-gray-400' }}">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-sm font-extrabold text-gray-900">Recent Transactions</h3>
                <p class="text-xs text-gray-500 mt-0.5">Latest sales transactions in your community stores</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">ID</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Buyer</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Lapak/Store</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Purchased Items</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Total</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($recentTransactions as $trx)
                    <tr class="hover:bg-gray-50/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-900">#{{ $trx->id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">{{ $trx->user->name ?? 'Deleted User' }}</div>
                            <div class="text-xs text-gray-400">{{ $trx->user->email ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-700">
                            {{ $trx->toko->nama_toko ?? 'Independent Seller' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            @if($trx->details && $trx->details->count() > 0)
                                @foreach($trx->details as $d)
                                    <div class="text-xs font-medium">{{ $d->barang->nama_barang ?? 'Deleted Product' }} <span class="text-gray-400">(x{{ $d->jumlah }})</span></div>
                                @endforeach
                            @else
                                <span class="text-xs italic text-gray-400">No items detail</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-extrabold text-gray-900">
                            Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($trx->status == 'selesai') bg-emerald-50 text-emerald-800
                                @elseif($trx->status == 'menunggu_verifikasi') bg-amber-50 text-amber-800
                                @elseif($trx->status == 'proses') bg-blue-50 text-blue-800
                                @elseif($trx->status == 'pending') bg-gray-50 text-gray-600
                                @else bg-rose-50 text-rose-800
                                @endif">
                                {{ ucfirst($trx->status === 'menunggu_verifikasi' ? 'Verification' : $trx->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-folder-open text-4xl block text-gray-200 mb-3"></i>
                            No transaction records found for this community.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
