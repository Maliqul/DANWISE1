@extends('layouts.komunitas')

@section('title', 'Persetujuan Seller')
@section('page-title', 'Persetujuan Seller')

@section('content')
<div class="space-y-6">
    <!-- Header Deskripsi Halaman -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h3 class="text-sm font-extrabold text-gray-900">Kelola Seller</h3>
            <p class="text-xs text-gray-500 mt-0.5">Setujui atau tolak permintaan keanggotaan seller mahasiswa di komunitas kampus Anda</p>
        </div>
        <div class="bg-red-50 text-red-700 text-xs font-bold px-3 py-1.5 rounded-lg border border-red-100 flex items-center gap-1.5">
            <i class="fas fa-user-clock"></i> Menunggu Persetujuan: {{ $sellers->where('status', 'pending')->count() }}
        </div>
    </div>

    <!-- Kartu Tabel Data -->
    <div class="bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-150 text-sm">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Nama Seller</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Alamat Email</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Nama Toko / Lapak</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-400 uppercase tracking-wider text-xs">Status</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400 uppercase tracking-wider text-xs">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($sellers as $seller)
                    <tr class="hover:bg-gray-50/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-red-50 text-red-600 flex items-center justify-center font-bold text-sm">
                                    {{ substr($seller->name, 0, 1) }}
                                </div>
                                <span class="font-bold text-gray-900">{{ $seller->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-500">
                            {{ $seller->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($seller->tokos->isNotEmpty())
                                <span class="font-bold text-gray-800">{{ $seller->tokos->first()->nama_toko }}</span>
                                <div class="text-[10px] text-gray-400 mt-0.5"><i class="fas fa-location-dot mr-1"></i>{{ $seller->tokos->first()->alamat }}</div>
                            @else
                                <span class="text-xs italic text-gray-400">Belum Ada Toko</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($seller->status == 'approved') bg-emerald-50 text-emerald-800
                                @elseif($seller->status == 'pending') bg-amber-50 text-amber-800
                                @else bg-rose-50 text-rose-800
                                @endif">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                    @if($seller->status == 'approved') bg-emerald-500
                                    @elseif($seller->status == 'pending') bg-amber-500
                                    @else bg-rose-500
                                    @endif"></span>
                                {{ $seller->status == 'approved' ? 'Disetujui' : ($seller->status == 'pending' ? 'Menunggu' : 'Ditolak') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($seller->status == 'pending')
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Setujui -->
                                    <form action="{{ route('komunitas.seller_approve', $seller->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs shadow-md shadow-emerald-600/10 hover:shadow-emerald-700/20 transition-all flex items-center gap-1">
                                            <i class="fas fa-check-circle"></i> Setujui
                                        </button>
                                    </form>
                                    <!-- Tombol Tolak -->
                                    <form action="{{ route('komunitas.seller_reject', $seller->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak permintaan seller ini?')">
                                        @csrf
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs shadow-md shadow-rose-600/10 hover:shadow-rose-700/20 transition-all flex items-center gap-1">
                                            <i class="fas fa-times-circle"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif($seller->status == 'approved')
                                <span class="text-xs text-gray-400 italic font-medium">Disetujui pada {{ $seller->updated_at->format('d M Y') }}</span>
                            @else
                                <span class="text-xs text-gray-400 italic font-medium">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-user-group text-4xl block text-gray-200 mb-3"></i>
                            Belum ada permintaan seller di komunitas ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tautan Pagination -->
        @if($sellers->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $sellers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
