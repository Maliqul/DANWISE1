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
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div class="font-medium text-gray-900">{{ $transaksi->barang->nama_barang ?? 'Barang Terhapus' }}</div>
                        <div class="text-xs text-red-600 mt-0.5">Rp {{ number_format($transaksi->barang->harga ?? 0, 0, ',', '.') }} / pcs</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                        {{ $transaksi->jumlah }} pcs
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($transaksi->status == 'selesai') bg-emerald-50 text-emerald-800
                            @elseif($transaksi->status == 'pending') bg-amber-50 text-amber-800
                            @elseif($transaksi->status == 'proses') bg-blue-50 text-blue-800
                            @else bg-rose-50 text-rose-800
                            @endif">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                @if($transaksi->status == 'selesai') bg-emerald-500
                                @elseif($transaksi->status == 'pending') bg-amber-500
                                @elseif($transaksi->status == 'proses') bg-blue-500
                                @else bg-rose-500
                                @endif"></span>
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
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
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">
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
