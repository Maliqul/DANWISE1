@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Form Transaksi Baru</h3>
        <p class="text-xs text-gray-500 mt-0.5">Isi data di bawah ini untuk menambahkan riwayat transaksi baru. Total harga akan dihitung secara otomatis.</p>
    </div>

    <form action="{{ route('dashboard.transaksis.store') }}" method="POST">
        @csrf
        <div class="space-y-6">
            <!-- Pembeli (User) -->
            <div>
                <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-2">Nama Pembeli (User)</label>
                <select id="user_id" name="user_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    <option value="" disabled selected>Pilih Pembeli</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Barang (Barang) -->
            <div>
                <label for="barang_id" class="block text-sm font-semibold text-gray-700 mb-2">Produk Barang</label>
                <select id="barang_id" name="barang_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    <option value="" disabled selected>Pilih Produk</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama_barang }} (Harga: Rp {{ number_format($barang->harga, 0, ',', '.') }} - Toko: {{ $barang->toko->nama_toko ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('barang_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Jumlah & Status (Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Jumlah -->
                <div>
                    <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Barang</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" required min="1"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: 2">
                    @error('jumlah') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status Transaksi</label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                        <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses (Diproses)</option>
                        <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai (Berhasil)</option>
                        <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>Batal (Dibatalkan)</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan Transaksi</span>
                </button>
                <a href="{{ route('dashboard.transaksis.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
