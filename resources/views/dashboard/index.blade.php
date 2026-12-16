@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Overview Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Primary Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Users Stat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Pengguna</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['users'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl">
                <i class="fas fa-users text-2xl"></i>
            </div>
        </div>

        <!-- Tokos Stat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Toko</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['tokos'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl">
                <i class="fas fa-store text-2xl"></i>
            </div>
        </div>

        <!-- Barangs Stat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Barang</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['barangs'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl">
                <i class="fas fa-box text-2xl"></i>
            </div>
        </div>

        <!-- Transaksis Stat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Transaksi</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['transaksis'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl">
                <i class="fas fa-receipt text-2xl"></i>
            </div>
        </div>

        <!-- Komunitas Stat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Komunitas</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['komunitas'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl">
                <i class="fas fa-users-viewfinder text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Secondary Stats Cards (Sellers & Approvals) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Independent Sellers -->
        <div class="bg-blue-50/50 rounded-2xl shadow-sm border border-blue-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Seller Independent</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['sellers_independent'], 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">Penjual tanpa afiliasi</p>
            </div>
            <div class="bg-white text-blue-600 p-4 rounded-2xl shadow-sm">
                <i class="fas fa-user-tag text-2xl"></i>
            </div>
        </div>

        <!-- Community Sellers -->
        <div class="bg-purple-50/50 rounded-2xl shadow-sm border border-purple-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-purple-600">Seller Komunitas</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['sellers_komunitas'], 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">Penjual di bawah naungan komunitas</p>
            </div>
            <div class="bg-white text-purple-600 p-4 rounded-2xl shadow-sm">
                <i class="fas fa-users-rectangle text-2xl"></i>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="bg-amber-50/50 rounded-2xl shadow-sm border border-amber-100 p-6 flex items-center justify-between hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Menunggu Persetujuan</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ number_format($stats['pending_approvals'], 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">Menunggu persetujuan admin</p>
            </div>
            <div class="bg-white text-amber-500 p-4 rounded-2xl shadow-sm">
                <i class="fas fa-user-clock text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Main Section: Recent Transaksis & Info -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Recent Transaksis Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden xl:col-span-2">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Transaksi Terbaru</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar transaksi yang baru masuk di platform</p>
                </div>
                <a href="{{ route('dashboard.transaksis.index') }}" class="text-xs font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                    Lihat Semua
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pembeli</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Barang</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Harga</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($recent_transaksis as $transaksi)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">#{{ $transaksi->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaksi->user->name ?? 'User Terhapus' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($transaksi->details && $transaksi->details->count() > 0)
                                    @foreach($transaksi->details as $detail)
                                        <div>{{ $detail->barang->nama_barang ?? 'Barang Terhapus' }}</div>
                                    @endforeach
                                @else
                                    <span class="text-xs text-gray-400 italic">Tidak ada detail</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaksi->details ? $transaksi->details->sum('jumlah') : 0 }} pcs</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if($transaksi->status == 'selesai') bg-emerald-50 text-emerald-800
                                    @elseif($transaksi->status == 'pending') bg-amber-50 text-amber-800
                                    @elseif($transaksi->status == 'proses') bg-blue-50 text-blue-800
                                    @else bg-rose-50 text-rose-800
                                    @endif">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-400">
                                <i class="fas fa-receipt text-3xl mb-3 text-gray-200 block"></i>
                                Belum ada riwayat transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Info Card / Admin Guide -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900 mb-4">Informasi Sistem</h3>
                <div class="space-y-4">
                    <div class="flex gap-3 items-start">
                        <div class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-info text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800">Verifikasi Toko</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Admin bertanggung jawab memverifikasi toko baru sebelum mereka dapat mulai berjualan di aplikasi mobile.</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-3 items-start">
                        <div class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-users-rectangle text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800">Manajemen Komunitas</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Tambah komunitas baru lewat admin agar langsung aktif (approved), atau tinjau pendaftaran komunitas mandiri yang masuk.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 items-start">
                        <div class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-tag text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800">Jenis Seller</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Kini sistem membedakan antara Seller Independent dan Seller Komunitas. Atur afiliasi di menu Users.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="bg-red-50 rounded-xl p-4 text-xs text-red-800 flex items-start gap-2.5">
                    <i class="fas fa-triangle-exclamation mt-0.5 flex-shrink-0"></i>
                    <p>Gunakan portal admin secara bijak. Setiap penghapusan data toko atau user akan turut menghapus relasi data barang dan transaksi terkait (*cascade delete*).</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
