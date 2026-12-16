@extends('layouts.app')

@section('title', 'Tokos')
@section('page-title', 'Manajemen Toko')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="text-base font-bold text-gray-900">Daftar Toko</h3>
        <p class="text-xs text-gray-500 mt-0.5">Kelola verifikasi toko, lokasi, dan relasi pemilik</p>
    </div>
    @if(Auth::user()->role === 'admin')
    <a href="{{ route('dashboard.tokos.create') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Toko</span>
    </a>
    @endif
</div>

<!-- Tab Filter Jenis Seller -->
<div class="mb-4 flex items-center gap-2">
    <a href="{{ route('dashboard.tokos.index') }}"
       class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors {{ !request('jenis') ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        Semua
    </a>
    <a href="{{ route('dashboard.tokos.index', ['jenis' => 'independent']) }}"
       class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors {{ request('jenis') === 'independent' ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        Independent
    </a>
    <a href="{{ route('dashboard.tokos.index', ['jenis' => 'komunitas']) }}"
       class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors {{ request('jenis') === 'komunitas' ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        Komunitas
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Toko</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pemilik</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Seller</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Koordinat (Lat, Lng)</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status Verifikasi</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($tokos as $toko)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">#{{ $toko->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $toko->nama_toko }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $toko->user->name ?? 'Pemilik Terhapus' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($toko->user)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                {{ $toko->user->getSellerTypeLabel() }}
                            </span>
                        @else
                            <span class="text-gray-300 italic text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $toko->alamat }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">
                        @if($toko->latitude && $toko->longitude)
                            {{ number_format($toko->latitude, 5) }}, {{ number_format($toko->longitude, 5) }}
                        @else
                            <span class="text-gray-300 italic text-xs">Belum diatur</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($toko->status_verifikasi) bg-emerald-50 text-emerald-800
                            @else bg-amber-50 text-amber-800
                            @endif">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5 @if($toko->status_verifikasi) bg-emerald-500 @else bg-amber-500 @endif"></span>
                            {{ $toko->status_verifikasi ? 'Terverifikasi' : 'Menunggu Verifikasi' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="inline-flex items-center justify-center gap-3">
                            @if(!$toko->status_verifikasi)
                            <form action="{{ route('dashboard.tokos.verifikasi', $toko->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-emerald-600 hover:text-emerald-700 transition-colors flex items-center gap-1">
                                    <i class="fas fa-check text-xs"></i> <span>Verifikasi</span>
                                </button>
                            </form>
                            @endif
                            
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('dashboard.tokos.edit', $toko->id) }}" class="text-gray-600 hover:text-red-600 transition-colors flex items-center gap-1">
                                <i class="fas fa-edit text-xs"></i> <span>Edit</span>
                            </a>
                            <form action="{{ route('dashboard.tokos.destroy', $toko->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus toko ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors flex items-center gap-1">
                                    <i class="fas fa-trash-can text-xs"></i> <span>Hapus</span>
                                </button>
                            </form>
                            @else
                            <span class="text-gray-400 text-xs italic">Hanya Pengawas</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-400">
                        <i class="fas fa-store text-4xl text-gray-200 mb-3 block"></i>
                        Tidak ada data toko.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($tokos->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $tokos->links() }}
    </div>
    @endif
</div>
@endsection
