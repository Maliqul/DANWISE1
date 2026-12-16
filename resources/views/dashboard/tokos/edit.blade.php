@extends('layouts.app')

@section('title', 'Edit Toko')
@section('page-title', 'Edit Toko')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Ubah Data Toko</h3>
        <p class="text-xs text-gray-500 mt-0.5">Ubah informasi toko dan koordinat geografis di bawah ini</p>
    </div>

    <form action="{{ route('dashboard.tokos.update', $toko->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <!-- Nama Toko -->
            <div>
                <label for="nama_toko" class="block text-sm font-semibold text-gray-700 mb-2">Nama Toko</label>
                <input type="text" id="nama_toko" name="nama_toko" value="{{ old('nama_toko', $toko->nama_toko) }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan nama toko">
                @error('nama_toko') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Jenis Seller (read-only, melekat ke akun pemilik) -->
            <div class="flex items-center gap-3 bg-gray-50/50 p-4 border border-gray-200/50 rounded-xl">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                    <i class="fas fa-user-tag text-[10px] mr-1.5"></i>
                    {{ $toko->user->getSellerTypeLabel() }}
                </span>
                <p class="text-xs text-gray-500">Jenis seller mengikuti akun pemilik dan tidak bisa diubah dari sini.</p>
            </div>

            <!-- Pemilik (User) -->
            <div>
                <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-2">Pemilik Toko (Seller {{ $toko->user->isSellerIndependent() ? 'Independent' : 'Komunitas' }})</label>
                <select id="user_id" name="user_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    @foreach($sellersSejenis as $seller)
                        <option value="{{ $seller->id }}" {{ old('user_id', $toko->user_id) == $seller->id ? 'selected' : '' }}>
                            {{ $seller->name }} ({{ $seller->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Alamat -->
            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Toko</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $toko->alamat) }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan alamat lengkap toko">
                @error('alamat') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Koordinat LBS (Latitude & Longitude) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Latitude -->
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">Latitude <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $toko->latitude) }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: -5.1476">
                    @error('latitude') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Longitude -->
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">Longitude <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $toko->longitude) }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: 119.4327">
                    @error('longitude') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Status Verifikasi -->
            <div class="flex items-center gap-3 bg-gray-50/50 p-4 border border-gray-200/50 rounded-xl">
                <input type="checkbox" id="status_verifikasi" name="status_verifikasi" value="1" {{ old('status_verifikasi', $toko->status_verifikasi) ? 'checked' : '' }}
                    class="h-4.5 w-4.5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                <label for="status_verifikasi" class="text-sm font-semibold text-gray-700 select-none cursor-pointer">
                    Toko Terverifikasi (Dapat Dilihat oleh Buyer)
                </label>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan Toko</span>
                </button>
                <a href="{{ route('dashboard.tokos.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
