@extends('layouts.buyer')

@section('title', 'Dashboard Buyer')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Item di Keranjang</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['cart_items'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_transactions'] }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-receipt text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Transaksi Pending</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_transactions'] }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Transaksi Selesai</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['completed_transactions'] }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Transactions -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Transaksi Terbaru</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recent_transactions as $transaksi)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($transaksi->details && $transaksi->details->count() > 0)
                                    @foreach($transaksi->details as $detail)
                                        <div>{{ $detail->barang->nama_barang ?? 'Barang Terhapus' }}</div>
                                    @endforeach
                                @else
                                    <span class="text-xs text-gray-400 italic">Tidak ada detail</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $transaksi->details ? $transaksi->details->sum('jumlah') : 0 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($transaksi->status == 'completed') bg-green-100 text-green-800
                                    @elseif($transaksi->status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">
                <a href="{{ route('buyer.transactions.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Semua →</a>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Item di Keranjang</h3>
                <a href="{{ route('buyer.cart.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Semua →</a>
            </div>
            <div class="p-6">
                @forelse($cart_items as $cart)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">{{ $cart->barang->nama_barang }}</p>
                        <p class="text-sm text-gray-500">{{ $cart->barang->toko->nama_toko }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">x{{ $cart->jumlah }}</p>
                        <p class="font-medium text-gray-900">Rp {{ number_format($cart->barang->harga * $cart->jumlah, 0, ',', '.') }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-500 text-sm">Keranjang kosong</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('buyer.tokos.index') }}" class="flex items-center p-4 border rounded-lg hover:bg-blue-50 transition">
                <i class="fas fa-store text-blue-600 text-2xl mr-4"></i>
                <div>
                    <p class="font-medium text-gray-900">Cari Toko</p>
                    <p class="text-sm text-gray-500">Temukan toko terdekat</p>
                </div>
            </a>
            <a href="{{ route('buyer.products.index') }}" class="flex items-center p-4 border rounded-lg hover:bg-green-50 transition">
                <i class="fas fa-box text-green-600 text-2xl mr-4"></i>
                <div>
                    <p class="font-medium text-gray-900">Lihat Produk</p>
                    <p class="text-sm text-gray-500">Jelajahi semua produk</p>
                </div>
            </a>
            <a href="{{ route('buyer.cart.index') }}" class="flex items-center p-4 border rounded-lg hover:bg-yellow-50 transition">
                <i class="fas fa-shopping-cart text-yellow-600 text-2xl mr-4"></i>
                <div>
                    <p class="font-medium text-gray-900">Keranjang</p>
                    <p class="text-sm text-gray-500">Lihat keranjang belanja</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

