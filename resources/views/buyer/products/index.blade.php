@extends('layouts.buyer')

@section('title', 'Daftar Produk')
@section('page-title', 'Daftar Produk')

@section('content')
<div class="mb-4">
    <form method="GET" action="{{ route('buyer.products.index') }}" class="flex gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." 
               class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select name="toko_id" class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Toko</option>
            @foreach($tokos as $toko)
            <option value="{{ $toko->id }}" {{ request('toko_id') == $toko->id ? 'selected' : '' }}>
                {{ $toko->nama_toko }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-search mr-2"></i>Cari
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($barangs as $barang)
    <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
        <div class="p-4">
            @if($barang->gambar)
            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" 
                 class="w-full h-48 object-cover rounded-lg mb-4">
            @else
            <div class="w-full h-48 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                <i class="fas fa-image text-gray-400 text-4xl"></i>
            </div>
            @endif
            
            <h4 class="font-semibold text-gray-900 mb-2">{{ $barang->nama_barang }}</h4>
            <p class="text-sm text-gray-500 mb-2">{{ $barang->toko->nama_toko }}</p>
            <p class="text-lg font-bold text-blue-600 mb-2">Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-500 mb-4">Stok: {{ $barang->stok }}</p>
            
            <a href="{{ route('buyer.products.show', $barang->id) }}" 
               class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Lihat Detail
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12">
        <i class="fas fa-box text-gray-300 text-6xl mb-4"></i>
        <p class="text-gray-500">Tidak ada produk ditemukan</p>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $barangs->links() }}
</div>
@endsection

