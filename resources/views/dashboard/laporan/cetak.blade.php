<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak LPJ & Cash Flow - {{ $toko->nama_toko }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1f2937;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff;
                padding: 0;
            }
            .print-border {
                border: 1px solid #e5e7eb !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 py-10 px-4">
    <!-- Floating Action Bar -->
    <div class="max-w-4xl mx-auto mb-6 no-print flex justify-between items-center bg-white rounded-2xl shadow-sm border border-gray-150 p-4">
        <a href="{{ route('dashboard.laporan.index') }}" class="flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <button onclick="window.print()" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm shadow-lg shadow-red-600/10 transition-all flex items-center gap-2">
            <i class="fas fa-print"></i>
            <span>Cetak Sekarang</span>
        </button>
    </div>

    <!-- Printable Area Sheet -->
    <div class="max-w-4xl mx-auto bg-white p-10 shadow-sm border border-gray-150 rounded-2xl print:shadow-none print:border-none print:p-0">
        <!-- Header Laporan -->
        <div class="text-center border-b-2 border-red-600 pb-6 mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">LAPORAN PERTANGGUNGJAWABAN (LPJ) & CASH FLOW</h1>
            <h2 class="text-lg font-bold text-red-600 mt-1">DANWISE CAMPUS MARKETPLACE</h2>
            <p class="text-xs text-gray-500 mt-2 font-medium">Periode 30 Hari Berjalan: {{ $startDate->format('d M Y') }} s/d {{ $endDate->format('d M Y') }}</p>
        </div>

        <!-- Profil Toko & Owner -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-gray-50 p-6 rounded-2xl border border-gray-100 print:bg-white print:border print:border-gray-200">
            <div>
                <h3 class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2">Informasi Toko / Usaha</h3>
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-1 font-semibold text-gray-500 w-32">Nama Toko</td>
                        <td class="py-1 font-bold text-gray-900">: {{ $toko->nama_toko }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-gray-500">ID Toko</td>
                        <td class="py-1 text-gray-900">: #{{ $toko->id }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-gray-500">Alamat Lapak</td>
                        <td class="py-1 text-gray-900">: {{ $toko->alamat }}</td>
                    </tr>
                </table>
            </div>
            <div>
                <h3 class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2">Pemilik & Afilasi</h3>
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-1 font-semibold text-gray-500 w-32">Nama Pengelola</td>
                        <td class="py-1 font-bold text-gray-900">: {{ $toko->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-gray-500">Kontak Email</td>
                        <td class="py-1 text-gray-900">: {{ $toko->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-gray-500">Afiliasi</td>
                        <td class="py-1 text-gray-900">: 
                            @if($toko->komunitas)
                                <span class="font-semibold text-red-700">{{ $toko->komunitas->nama_komunitas }}</span>
                            @else
                                <span class="text-gray-500 italic">Penjual Independen</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Ringkasan Arus Kas (Cash Flow Summary) -->
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3 border-l-4 border-red-600 pl-2">I. Ringkasan Arus Kas (Cash Flow)</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="border border-gray-200 rounded-xl p-4 text-center">
                <span class="text-xs font-medium text-gray-500">Total Pemasukan</span>
                <p class="text-lg font-bold text-emerald-600 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-4 text-center">
                <span class="text-xs font-medium text-gray-500">Barang Terjual</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $totalPcsTerjual }} pcs</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-4 text-center">
                <span class="text-xs font-medium text-gray-500">Transaksi Selesai</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $transaksiSelesaiCount }} trx</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-4 text-center">
                <span class="text-xs font-medium text-gray-500">Validasi Diproses</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $transaksiProsesCount }} trx</p>
            </div>
        </div>

        <!-- Rincian Buku Besar (Buku Besar) -->
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3 border-l-4 border-red-600 pl-2">II. Buku Besar Penjualan Detail</h3>
        <div class="border border-gray-200 rounded-2xl overflow-hidden mb-12">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">ID</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Pelanggan</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Produk</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Qty</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Total Harga</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-900">#{{ $transaksi->id }}</td>
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-gray-900">{{ $transaksi->user->name ?? 'User Terhapus' }}</td>
                        <td class="px-4 py-3 text-gray-900">
                            @if($transaksi->details && $transaksi->details->count() > 0)
                                @foreach($transaksi->details as $detail)
                                    <div class="font-medium text-gray-900">{{ $detail->barang->nama_barang ?? 'Barang Terhapus' }}</div>
                                @endforeach
                            @else
                                <span class="text-xs text-gray-400 italic text-gray-400">Tidak ada detail</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-gray-500">
                            @if($transaksi->details && $transaksi->details->count() > 0)
                                @foreach($transaksi->details as $detail)
                                    <div>{{ $detail->jumlah }} pcs</div>
                                @endforeach
                            @else
                                <span>0</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs font-semibold">
                                @if($transaksi->status === 'selesai')
                                    <span class="text-emerald-600">Selesai</span>
                                @elseif($transaksi->status === 'proses')
                                    <span class="text-blue-600">Valid</span>
                                @elseif($transaksi->status === 'menunggu_verifikasi')
                                    <span class="text-amber-600">Verifikasi</span>
                                @elseif($transaksi->status === 'pending')
                                    <span class="text-gray-400">Pending</span>
                                @else
                                    <span class="text-red-600">Batal</span>
                                @endif
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada riwayat transaksi pada 30 hari berjalan ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Lembar Pengesahan (Signatures) -->
        <div class="mt-16">
            <h4 class="text-center text-sm font-bold text-gray-900 mb-10">LEMBAR PENGESAHAN LAPORAN KEUANGAN</h4>
            <div class="grid grid-cols-3 text-center text-sm gap-4">
                <!-- Penjual -->
                <div>
                    <span class="text-gray-500 text-xs block mb-12">Dibuat Oleh,<br>Pemilik Usaha / Toko</span>
                    <span class="font-bold text-gray-900 border-b border-gray-400 pb-1 px-4 block w-fit mx-auto">{{ $toko->user->name ?? 'Mahasiswa Penjual' }}</span>
                    <span class="text-xs text-gray-400 block mt-1">NIM / Akun Mahasiswa</span>
                </div>
                
                <!-- Komunitas (jika berafiliasi) -->
                <div>
                    @if($toko->komunitas)
                        <span class="text-gray-500 text-xs block mb-12">Disetujui Oleh,<br>Pengurus Komunitas Afiliasi</span>
                        <span class="font-bold text-gray-900 border-b border-gray-400 pb-1 px-4 block w-fit mx-auto">{{ $toko->komunitas->nama_komunitas }}</span>
                        <span class="text-xs text-gray-400 block mt-1">Validator Keuangan</span>
                    @else
                        <span class="text-gray-500 text-xs block mb-12">Disetujui Oleh,<br>Validator Finansial</span>
                        <span class="font-bold text-gray-500 border-b border-dashed border-gray-300 pb-1 px-8 block w-fit mx-auto">-</span>
                        <span class="text-xs text-gray-400 block mt-1">Tanpa Afiliasi Komunitas</span>
                    @endif
                </div>

                <!-- Admin Pusat -->
                <div>
                    <span class="text-gray-500 text-xs block mb-12">Disahkan Oleh,<br>Admin Pusat Danwise</span>
                    <span class="font-bold text-gray-900 border-b border-gray-400 pb-1 px-4 block w-fit mx-auto">Admin Pusat</span>
                    <span class="text-xs text-gray-400 block mt-1">Pengawas Makro Kampus</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Otomatis membuka window print saat halaman dibuka agar cepat di-save/print
        window.addEventListener('DOMContentLoaded', () => {
            // Tunda sebentar agar browser siap merender
            setTimeout(() => {
                window.print();
            }, 800);
        });
    </script>
</body>
</html>
