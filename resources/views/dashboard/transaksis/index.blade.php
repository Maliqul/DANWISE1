@extends('layouts.app')

@section('title', 'Transaksis')
@section('page-title', 'Manajemen Transaksi')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="text-base font-bold text-gray-900">Daftar Transaksi</h3>
        <p class="text-xs text-gray-500 mt-0.5">Kelola riwayat belanja, status pemrosesan, dan detail pembayaran pembeli</p>
    </div>
    <a href="{{ route('dashboard.transaksis.create') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Transaksi</span>
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pembeli (User)</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Barang</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Bukti QR</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($transaksis as $transaksi)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">#{{ $transaksi->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="font-medium text-gray-900">{{ $transaksi->user->name ?? 'User Terhapus' }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $transaksi->user->email ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        @if($transaksi->details && $transaksi->details->count() > 0)
                            @foreach($transaksi->details as $detail)
                                <div class="font-medium text-gray-900">{{ $detail->barang->nama_barang ?? 'Barang Terhapus' }}</div>
                                <div class="text-xs text-red-600">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</div>
                            @endforeach
                        @else
                            <span class="text-xs text-gray-400 italic">Tidak ada detail</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                        {{ $transaksi->details ? $transaksi->details->sum('jumlah') : 0 }} pcs
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($transaksi->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $transaksi->bukti_pembayaran) }}" target="_blank" 
                               class="inline-flex items-center gap-1.5 text-xs text-red-600 hover:text-red-700 font-bold bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-xl transition-all">
                                <i class="fas fa-qrcode text-sm"></i>
                                <span>Lihat QR</span>
                            </a>
                        @else
                            <span class="text-xs text-gray-400 italic">Belum Diunggah</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($transaksi->status == 'selesai') bg-emerald-50 text-emerald-800
                            @elseif($transaksi->status == 'menunggu_verifikasi') bg-amber-50 text-amber-800
                            @elseif($transaksi->status == 'proses') bg-blue-50 text-blue-800
                            @elseif($transaksi->status == 'pending') bg-gray-50 text-gray-600
                            @else bg-rose-50 text-rose-800
                            @endif">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                @if($transaksi->status == 'selesai') bg-emerald-500
                                @elseif($transaksi->status == 'menunggu_verifikasi') bg-amber-500
                                @elseif($transaksi->status == 'proses') bg-blue-500
                                @elseif($transaksi->status == 'pending') bg-gray-400
                                @else bg-rose-500
                                @endif"></span>
                            {{ $transaksi->status === 'menunggu_verifikasi' ? 'Butuh Validasi' : ucfirst($transaksi->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="flex flex-col gap-2 items-center justify-center">
                            <!-- Validasi QR Berjenjang -->
                            @if($transaksi->status === 'menunggu_verifikasi')
                                @php
                                    $canValidate = false;
                                    $toko = $transaksi->toko ?? null;
                                    if (Auth::user()->role === 'komunitas' && $toko && $toko->komunitas_id === Auth::user()->komunitas_id) {
                                        $canValidate = true;
                                    } elseif (Auth::user()->role === 'admin' && $toko && $toko->komunitas_id === null) {
                                        $canValidate = true;
                                    }
                                @endphp

                                @if($canValidate)
                                    <div class="flex items-center gap-1.5 mb-1.5">
                                        <form action="{{ route('dashboard.transaksis.validasi', $transaksi->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="setujui">
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-2.5 py-1.5 rounded-xl text-xs shadow-md shadow-emerald-600/10 transition-all flex items-center gap-1">
                                                <i class="fas fa-circle-check"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('dashboard.transaksis.validasi', $transaksi->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="tolak">
                                            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-2.5 py-1.5 rounded-xl text-xs shadow-md shadow-rose-600/10 transition-all flex items-center gap-1">
                                                <i class="fas fa-circle-xmark"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 italic mb-1">
                                        Menunggu Validasi 
                                        @if($toko && $toko->komunitas_id !== null)
                                            (Komunitas)
                                        @else
                                            (Admin Pusat)
                                        @endif
                                    </span>
                                @endif
                            @endif

                            <div class="inline-flex items-center justify-center gap-3">
                                <a href="{{ route('dashboard.transaksis.edit', $transaksi->id) }}" class="text-gray-600 hover:text-red-600 transition-colors flex items-center gap-1">
                                    <i class="fas fa-edit text-xs"></i> <span>Edit</span>
                                </a>
                                <form action="{{ route('dashboard.transaksis.destroy', $transaksi->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors flex items-center gap-1">
                                        <i class="fas fa-trash-can text-xs"></i> <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-400">
                        <i class="fas fa-receipt text-4xl text-gray-200 mb-3 block"></i>
                        Tidak ada data transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($transaksis->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $transaksis->links() }}
    </div>
    @endif
</div>
@endsection
