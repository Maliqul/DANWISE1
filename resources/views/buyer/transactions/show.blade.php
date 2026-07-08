@extends('layouts.buyer')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi #' . $transaction->id)

@section('content')
<div class="mb-6">
    <a href="{{ route('buyer.transactions.index') }}" class="text-blue-600 hover:text-blue-800">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Transaksi</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500">ID Transaksi</p>
                    <p class="font-medium text-gray-900">#{{ $transaction->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full 
                        @if($transaction->status == 'completed') bg-green-100 text-green-800
                        @elseif($transaction->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <p class="font-medium text-gray-900">{{ $transaction->created_at->format('d M Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Produk</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Toko</p>
                    <p class="font-medium text-gray-900">{{ $transaction->toko->nama_toko ?? '-' }}</p>
                </div>
                
                <div class="border-t pt-3">
                    <p class="text-sm text-gray-500 mb-2">Daftar Barang</p>
                    <div class="divide-y divide-gray-100">
                        @foreach($transaction->details as $detail)
                            <div class="py-2 flex justify-between text-sm">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $detail->barang->nama_barang ?? 'Barang Terhapus' }}</p>
                                    <p class="text-xs text-gray-500">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }} x {{ $detail->jumlah }}</p>
                                </div>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($detail->harga_satuan * $detail->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t">
                    <p class="text-sm text-gray-500">Total Harga</p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

