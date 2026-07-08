@extends('layouts.app')

@section('title', 'Laporan Pertanggungjawaban')
@section('page-title', 'Laporan Pertanggungjawaban (LPJ)')

@section('content')
<div class="mb-6">
    <h3 class="text-base font-bold text-gray-900">Siklus Laporan Keuangan</h3>
    <p class="text-xs text-gray-500 mt-0.5">Sesuai peraturan kepatuhan administrasi, setiap toko wajib mengevaluasi Laporan Cash Flow dan Laporan Pertanggungjawaban (LPJ) setiap 30 hari berjalan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Quick Stats -->
    <div class="bg-gradient-to-r from-red-800 to-red-700 text-white rounded-2xl p-6 shadow-sm flex flex-col justify-between">
        <div>
            <i class="fas fa-file-invoice-dollar text-2xl mb-4 opacity-80"></i>
            <h4 class="text-sm font-semibold text-red-100">Kepatuhan Laporan</h4>
            <p class="text-2xl font-bold mt-2">30 Hari</p>
        </div>
        <p class="text-xs text-red-200 mt-4">Siklus wajib cetak dan unduh LPJ oleh masing-masing pemilik usaha mahasiswa.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
        <div>
            <i class="fas fa-clipboard-list-check text-2xl text-red-600 mb-4"></i>
            <h4 class="text-sm font-semibold text-gray-800">Toko Terdaftar</h4>
            <p class="text-2xl font-bold mt-2 text-gray-900">{{ $tokos->count() }} Toko</p>
        </div>
        <p class="text-xs text-gray-400 mt-4">Jumlah lapak aktif yang dipantau arus kasnya dalam sistem Danwise.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
        <div>
            <i class="fas fa-scale-balanced text-2xl text-red-600 mb-4"></i>
            <h4 class="text-sm font-semibold text-gray-800">Transparansi Kas</h4>
            <p class="text-2xl font-bold mt-2 text-gray-900">100% Valid</p>
        </div>
        <p class="text-xs text-gray-400 mt-4">Arus kas keluar masuk dicatat real-time menggunakan bukti transaksi QR.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
    <div class="p-6 border-b border-gray-50 bg-gray-50/50">
        <h3 class="text-base font-bold text-gray-900">Pilih Toko untuk Cetak LPJ</h3>
        <p class="text-xs text-gray-500 mt-0.5">Daftar toko/lapak yang Anda kelola</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-white">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Toko</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pemilik</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Komunitas</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Laporan Keuangan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($tokos as $toko)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ $toko->nama_toko }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">ID Toko: #{{ $toko->id }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $toko->user->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($toko->komunitas)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-800">
                                {{ $toko->komunitas->nama_komunitas }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                Penjual Independen
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                        {{ $toko->alamat }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <a href="{{ route('dashboard.laporan.cetak', $toko->id) }}" target="_blank"
                           class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-xl text-xs shadow-md shadow-red-600/10 transition-all">
                            <i class="fas fa-print"></i>
                            <span>Cetak LPJ & Cash Flow (30 Hari)</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">
                        <i class="fas fa-store-slash text-4xl text-gray-200 mb-3 block"></i>
                        Tidak ada toko yang Anda kelola untuk pembuatan laporan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
