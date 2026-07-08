@extends('layouts.komunitas')

@section('title', 'Product Monitoring')
@section('page-title', 'Product Monitoring')

@section('content')
<div class="space-y-6">
    <!-- Header Page Description -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h3 class="text-sm font-extrabold text-gray-900">Inventory & Stock Monitoring</h3>
            <p class="text-xs text-gray-500 mt-0.5">Track products listed by your community sellers. Ensure stock levels are maintained.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100 font-bold">
                <i class="fas fa-circle-check mr-1.5"></i> In Stock
            </span>
            <span class="text-xs text-red-800 bg-red-50 px-3 py-1.5 rounded-lg border border-red-100 font-bold flex items-center">
                <span class="w-2 h-2 rounded-full bg-red-500 glow-red mr-1.5"></span> Low Stock (&le; 5)
            </span>
        </div>
    </div>

    <!-- Inventory Table Card -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-150 text-sm">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Image</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Product Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Store Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Price</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Stock</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400 uppercase tracking-wider text-xs">Alert Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($products as $product)
                    @php
                        $isLowStock = $product->stok <= 5;
                    @endphp
                    <tr class="transition-colors {{ $isLowStock ? 'bg-red-50/40 hover:bg-red-50/60' : 'hover:bg-gray-50/30' }}">
                        <!-- Image -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="w-12 h-12 rounded-lg border border-gray-200 overflow-hidden bg-gray-50 flex items-center justify-center shadow-inner">
                                @if($product->gambar)
                                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="Product Image" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-image text-gray-300 text-lg"></i>
                                @endif
                            </div>
                        </td>
                        <!-- Product Name -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-900">{{ $product->nama_barang }}</span>
                            <div class="text-[10px] text-gray-400 mt-0.5">ID: #{{ $product->id }}</div>
                        </td>
                        <!-- Store Name -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-semibold text-gray-800">{{ $product->toko->nama_toko ?? 'Unknown Store' }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Owner: {{ $product->toko->user->name ?? '-' }}</div>
                        </td>
                        <!-- Price -->
                        <td class="px-6 py-4 whitespace-nowrap font-extrabold text-gray-900">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </td>
                        <!-- Stock -->
                        <td class="px-6 py-4 whitespace-nowrap font-bold">
                            <span class="{{ $isLowStock ? 'text-red-600 text-lg' : 'text-gray-700' }}">{{ $product->stok }}</span> <span class="text-xs text-gray-400 font-medium">pcs</span>
                        </td>
                        <!-- Alert Status -->
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($isLowStock)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-100 text-red-800 border border-red-200 glow-red">
                                    <i class="fas fa-triangle-exclamation mr-1.5 text-red-600"></i> Low Stock!
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-100">
                                    <i class="fas fa-circle-check mr-1.5 text-emerald-600"></i> In Stock
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-box-open text-4xl block text-gray-200 mb-3"></i>
                            No products found from community sellers.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Links -->
        @if($products->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
