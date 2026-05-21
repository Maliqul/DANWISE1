@extends('layouts.buyer')

@section('title', 'Daftar Toko')
@section('page-title', 'Daftar Toko')

@section('content')
<div class="mb-4">
    <form method="GET" action="{{ route('buyer.tokos.index') }}" class="flex gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari toko..." 
               class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-search mr-2"></i>Cari
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($tokos as $toko)
    <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
        <div class="p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-900">{{ $toko->nama_toko }}</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $toko->alamat }}
                    </p>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                    <i class="fas fa-check-circle mr-1"></i>Terverifikasi
                </span>
            </div>
            
            @if($toko->latitude && $toko->longitude)
            <p class="text-xs text-gray-400 mb-4">
                <i class="fas fa-location-dot mr-1"></i>
                @if(isset($toko->distance))
                    {{ number_format($toko->distance, 2) }} km
                @else
                    Lokasi tersedia
                @endif
            </p>
            @endif

            <div class="mb-4">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-box mr-1"></i>{{ $toko->barangs->count() }} Produk
                </p>
            </div>

            <a href="{{ route('buyer.tokos.show', $toko->id) }}" 
               class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Lihat Toko
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12">
        <i class="fas fa-store text-gray-300 text-6xl mb-4"></i>
        <p class="text-gray-500">Tidak ada toko ditemukan</p>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $tokos->links() }}
</div>
@endsection

