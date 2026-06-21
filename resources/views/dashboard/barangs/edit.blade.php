@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Ubah Data Barang</h3>
        <p class="text-xs text-gray-500 mt-0.5">Ubah informasi produk, harga, stok, dan gambar katalog</p>
    </div>

    <form action="{{ route('dashboard.barangs.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <!-- Nama Barang -->
            <div>
                <label for="nama_barang" class="block text-sm font-semibold text-gray-700 mb-2">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan nama produk barang">
                @error('nama_barang') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Toko Asosiasi -->
            <div>
                <label for="toko_id" class="block text-sm font-semibold text-gray-700 mb-2">Toko Penjual</label>
                <select id="toko_id" name="toko_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    @foreach($tokos as $toko)
                        <option value="{{ $toko->id }}" {{ old('toko_id', $barang->toko_id) == $toko->id ? 'selected' : '' }}>
                            {{ $toko->nama_toko }} (Pemilik: {{ $toko->user->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('toko_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Harga & Stok (Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Harga -->
                <div>
                    <label for="harga" class="block text-sm font-semibold text-gray-700 mb-2">Harga Barang (Rp)</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', $barang->harga) }}" required min="0"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: 15000">
                    @error('harga') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label for="stok" class="block text-sm font-semibold text-gray-700 mb-2">Stok Barang</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $barang->stok) }}" required min="0"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: 50">
                    @error('stok') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Produk <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan deskripsi spesifikasi atau penjelasan barang...">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Gambar upload -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Produk</label>
                
                @if($barang->gambar)
                    <div class="mb-4 flex items-center gap-4 p-4 border border-gray-150 rounded-xl bg-gray-50/50">
                        <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="w-20 h-20 object-cover rounded-xl border border-gray-100 shadow-sm">
                        <div>
                            <span class="text-xs font-semibold text-gray-500 block">File gambar terunggah:</span>
                            <span class="text-xs text-gray-400 font-mono break-all">{{ $barang->gambar }}</span>
                        </div>
                    </div>
                @endif

                <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100/50 transition-colors">
                    <div class="space-y-1 text-center">
                        <i class="far fa-image text-3xl text-gray-400 mb-2 block"></i>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="gambar" class="relative cursor-pointer bg-white rounded-md font-semibold text-red-600 hover:text-red-700 focus-within:outline-none">
                                <span>Pilih file gambar baru</span>
                                <input id="gambar" name="gambar" type="file" class="sr-only" accept="image/*">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah gambar. PNG, JPG, JPEG, atau WEBP hingga 2MB</p>
                    </div>
                </div>
                @error('gambar') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('dashboard.barangs.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
