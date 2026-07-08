@extends('layouts.app')

@section('title', 'Barangs')
@section('page-title', 'Manajemen Barang')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="text-base font-bold text-gray-900">Daftar Barang / Produk</h3>
        <p class="text-xs text-gray-500 mt-0.5">Kelola data katalog produk, stok, harga, dan gambar barang</p>
    </div>
    {{-- Admin DAN Komunitas bisa tambah barang --}}
    <a href="{{ route('dashboard.barangs.create') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Barang</span>
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Gambar</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Barang</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Toko</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($barangs as $barang)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">#{{ $barang->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($barang->gambar)
                            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="w-12 h-12 object-cover rounded-xl border border-gray-100 shadow-sm">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-gray-50 border border-dashed border-gray-200 text-gray-300 flex items-center justify-center" title="Tidak ada gambar">
                                <i class="far fa-image text-lg"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $barang->nama_barang }}</div>
                        <div class="text-xs text-gray-400 max-w-xs truncate mt-0.5">{{ $barang->deskripsi ?? 'Tidak ada deskripsi' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fas fa-store text-gray-400 text-xs"></i>
                            <span>{{ $barang->toko->nama_toko ?? 'Toko Terhapus' }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($barang->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{-- LOGIKA STOK: lebih dari 10 = normal, 1-10 = menipis (warning), 0 = habis (bahaya) --}}
                        @if($barang->stok > 10)
                            <span class="font-semibold text-gray-900">{{ $barang->stok }} pcs</span>
                        @elseif($barang->stok > 0)
                            <span class="font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg text-xs">⚠ {{ $barang->stok }} pcs (Stok Menipis!)</span>
                        @else
                            <span class="font-bold text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-lg text-xs">✗ Stok Habis!</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="inline-flex items-center justify-center gap-3">
                            {{-- Admin dan Komunitas keduanya boleh edit dan hapus barang --}}
                            <a href="{{ route('dashboard.barangs.edit', $barang->id) }}" class="text-gray-600 hover:text-red-600 transition-colors flex items-center gap-1">
                                <i class="fas fa-edit text-xs"></i> <span>Edit</span>
                            </a>
                            <form action="{{ route('dashboard.barangs.destroy', $barang->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang &quot;{{ $barang->nama_barang }}&quot;? Tindakan ini tidak bisa dibatalkan.')">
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
                        <i class="fas fa-box text-4xl text-gray-200 mb-3 block"></i>
                        Tidak ada data barang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($barangs->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $barangs->links() }}
    </div>
    @endif
</div>
@endsection
