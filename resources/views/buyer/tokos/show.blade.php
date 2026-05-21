@extends('layouts.buyer')

@section('title', $toko->nama_toko)
@section('page-title', $toko->nama_toko)

@section('content')
<div class="mb-6">
    <a href="{{ route('buyer.tokos.index') }}" class="text-blue-600 hover:text-blue-800">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $toko->nama_toko }}</h2>
            <p class="text-gray-600 mt-2">
                <i class="fas fa-map-marker-alt mr-2"></i>{{ $toko->alamat }}
            </p>
            @if($toko->latitude && $toko->longitude)
            <p class="text-sm text-gray-500 mt-1">
                <i class="fas fa-location-dot mr-1"></i>Koordinat: {{ $toko->latitude }}, {{ $toko->longitude }}
            </p>
            @endif
        </div>
        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
            <i class="fas fa-check-circle mr-1"></i>Terverifikasi
        </span>
    </div>
</div>

<div class="mb-4">
    <h3 class="text-lg font-semibold text-gray-800">Produk dari Toko Ini</h3>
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
        <p class="text-gray-500">Tidak ada produk</p>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $barangs->links() }}
</div>
@endsection

