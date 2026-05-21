@extends('layouts.buyer')

@section('title', $barang->nama_barang)
@section('page-title', $barang->nama_barang)

@section('content')
<div class="mb-6">
    <a href="{{ route('buyer.products.index') }}" class="text-blue-600 hover:text-blue-800">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Product Image -->
    <div class="bg-white rounded-lg shadow p-6">
        @if($barang->gambar)
        <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" 
             class="w-full rounded-lg">
        @else
        <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
            <i class="fas fa-image text-gray-400 text-6xl"></i>
        </div>
        @endif
    </div>

    <!-- Product Details -->
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $barang->nama_barang }}</h1>
        
        <div class="mb-4">
            <p class="text-sm text-gray-500">Dari Toko</p>
            <a href="{{ route('buyer.tokos.show', $barang->toko_id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                {{ $barang->toko->nama_toko }}
            </a>
        </div>

        <div class="mb-6">
            <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-500 mt-1">Stok: {{ $barang->stok }} unit</p>
        </div>

        @if($barang->deskripsi)
        <div class="mb-6">
            <h3 class="font-semibold text-gray-900 mb-2">Deskripsi</h3>
            <p class="text-gray-600">{{ $barang->deskripsi }}</p>
        </div>
        @endif

        @if($barang->stok > 0)
        <form action="{{ route('buyer.cart.store') }}" method="POST" class="mb-4">
            @csrf
            <input type="hidden" name="barang_id" value="{{ $barang->id }}">
            <div class="flex items-center gap-4 mb-4">
                <label class="text-gray-700">Jumlah:</label>
                <input type="number" name="jumlah" value="1" min="1" max="{{ $barang->stok }}" 
                       class="w-20 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-shopping-cart mr-2"></i>Tambah ke Keranjang
            </button>
        </form>
        @else
        <button disabled class="w-full bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed">
            Stok Habis
        </button>
        @endif
    </div>
</div>

<!-- Related Products -->
@if($related_products->count() > 0)
<div class="mt-12">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Produk Lainnya dari Toko Ini</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($related_products as $product)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
            <div class="p-4">
                @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_barang }}" 
                     class="w-full h-32 object-cover rounded-lg mb-4">
                @else
                <div class="w-full h-32 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                    <i class="fas fa-image text-gray-400"></i>
                </div>
                @endif
                
                <h4 class="font-semibold text-gray-900 mb-2">{{ $product->nama_barang }}</h4>
                <p class="text-lg font-bold text-blue-600 mb-2">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                
                <a href="{{ route('buyer.products.show', $product->id) }}" 
                   class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection

