@extends('layouts.komunitas')

@section('title', 'Pemantauan Produk')
@section('page-title', 'Pemantauan Produk')

@section('content')
<div class="space-y-6">
    <!-- Header Deskripsi Halaman -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h3 class="text-sm font-extrabold text-gray-900">Pemantauan Inventaris & Stok</h3>
            <p class="text-xs text-gray-500 mt-0.5">Pantau produk yang didaftarkan oleh seller komunitas Anda. Pastikan tingkat stok tetap terjaga.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100 font-bold">
                <i class="fas fa-circle-check mr-1.5"></i> Stok Tersedia
            </span>
            <span class="text-xs text-red-800 bg-red-50 px-3 py-1.5 rounded-lg border border-red-100 font-bold flex items-center">
                <span class="w-2 h-2 rounded-full bg-red-500 glow-red mr-1.5"></span> Stok Menipis (&le; 5)
            </span>
        </div>
    </div>

    <!-- Kartu Tabel Inventaris -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-150 text-sm">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Gambar</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Nama Produk</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Nama Toko</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Harga</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Stok</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400 uppercase tracking-wider text-xs">Status Peringatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($products as $product)
                    @php
                        $isLowStock = $product->stok <= 5;
                    @endphp
                    <tr class="transition-colors {{ $isLowStock ? 'bg-red-50/40 hover:bg-red-50/60' : 'hover:bg-gray-50/30' }}">
                        <!-- Gambar -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="w-12 h-12 rounded-lg border border-gray-200 overflow-hidden bg-gray-50 flex items-center justify-center shadow-inner">
                                @if($product->gambar)
                                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="Gambar Produk" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-image text-gray-300 text-lg"></i>
                                @endif
                            </div>
                        </td>
                        <!-- Nama Produk -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-900">{{ $product->nama_barang }}</span>
                            <div class="text-[10px] text-gray-400 mt-0.5">ID: #{{ $product->id }}</div>
                        </td>
                        <!-- Nama Toko -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-semibold text-gray-800">{{ $product->toko->nama_toko ?? 'Toko Tidak Diketahui' }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Pemilik: {{ $product->toko->user->name ?? '-' }}</div>
                        </td>
                        <!-- Harga -->
                        <td class="px-6 py-4 whitespace-nowrap font-extrabold text-gray-900">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </td>
                        <!-- Stok -->
                        <td class="px-6 py-4 whitespace-nowrap font-bold">
                            <span class="{{ $isLowStock ? 'text-red-600 text-lg' : 'text-gray-700' }}">{{ $product->stok }}</span> <span class="text-xs text-gray-400 font-medium">pcs</span>
                        </td>
                        <!-- Status Peringatan -->
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($isLowStock)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-100 text-red-800 border border-red-200 glow-red">
                                    <i class="fas fa-triangle-exclamation mr-1.5 text-red-600"></i> Stok Menipis!
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-100">
                                    <i class="fas fa-circle-check mr-1.5 text-emerald-600"></i> Stok Tersedia
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-box-open text-4xl block text-gray-200 mb-3"></i>
                            Belum ada produk dari seller komunitas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tautan Pagination -->
        @if($products->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
