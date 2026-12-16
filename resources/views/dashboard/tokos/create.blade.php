@extends('layouts.app')

@section('title', 'Tambah Toko')
@section('page-title', 'Tambah Toko')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Form Toko Baru</h3>
        <p class="text-xs text-gray-500 mt-0.5">Pilih jenis seller terlebih dahulu, lalu pilih seller pemiliknya</p>
    </div>

    <form action="{{ route('dashboard.tokos.store') }}" method="POST">
        @csrf
        <div class="space-y-6">
            <!-- Nama Toko -->
            <div>
                <label for="nama_toko" class="block text-sm font-semibold text-gray-700 mb-2">Nama Toko</label>
                <input type="text" id="nama_toko" name="nama_toko" value="{{ old('nama_toko') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan nama toko">
                @error('nama_toko') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Jenis Seller -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Seller</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative flex items-center gap-2.5 p-3.5 border rounded-xl cursor-pointer transition-all
                        {{ old('jenis_seller') === 'komunitas' ? 'border-gray-200' : 'border-red-500 bg-red-50/50' }}">
                        <input type="radio" name="jenis_seller" value="independent" onchange="toggleJenisSeller('independent')"
                            {{ old('jenis_seller', 'independent') === 'independent' ? 'checked' : '' }}
                            class="h-4.5 w-4.5 text-red-600 focus:ring-red-500">
                        <div>
                            <p class="text-sm font-bold text-gray-800">Independent</p>
                            <p class="text-[11px] text-gray-500">Seller tanpa komunitas</p>
                        </div>
                    </label>
                    <label class="relative flex items-center gap-2.5 p-3.5 border rounded-xl cursor-pointer transition-all
                        {{ old('jenis_seller') === 'komunitas' ? 'border-red-500 bg-red-50/50' : 'border-gray-200' }}">
                        <input type="radio" name="jenis_seller" value="komunitas" onchange="toggleJenisSeller('komunitas')"
                            {{ old('jenis_seller') === 'komunitas' ? 'checked' : '' }}
                            class="h-4.5 w-4.5 text-red-600 focus:ring-red-500">
                        <div>
                            <p class="text-sm font-bold text-gray-800">Komunitas</p>
                            <p class="text-[11px] text-gray-500">Seller anggota komunitas</p>
                        </div>
                    </label>
                </div>
                @error('jenis_seller') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Seller Independent -->
            <div id="blok-independent" class="{{ old('jenis_seller', 'independent') === 'komunitas' ? 'hidden' : '' }}">
                <label for="user_id_independent" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Seller Independent</label>
                <select id="user_id_independent" name="user_id_independent"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    <option value="" disabled {{ old('user_id') ? '' : 'selected' }}>Pilih Seller Independent</option>
                    @forelse($independentSellers as $seller)
                        <option value="{{ $seller->id }}" {{ old('user_id') == $seller->id ? 'selected' : '' }}>
                            {{ $seller->name }} ({{ $seller->email }})
                        </option>
                    @empty
                        <option value="" disabled>Belum ada seller independent</option>
                    @endforelse
                </select>
                @error('user_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Seller Komunitas -->
            <div id="blok-komunitas" class="{{ old('jenis_seller') === 'komunitas' ? '' : 'hidden' }}">
                <label for="user_id_komunitas" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Seller Komunitas</label>
                <select id="user_id_komunitas" name="user_id_komunitas"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    <option value="" disabled {{ old('user_id') ? '' : 'selected' }}>Pilih Seller Komunitas</option>
                    @forelse($komunitasSellers as $seller)
                        <option value="{{ $seller->id }}" {{ old('user_id') == $seller->id ? 'selected' : '' }}>
                            {{ $seller->name }} &mdash; {{ $seller->komunitas->nama_komunitas ?? 'Komunitas' }} ({{ $seller->email }})
                        </option>
                    @empty
                        <option value="" disabled>Belum ada seller komunitas</option>
                    @endforelse
                </select>
                @error('user_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Alamat -->
            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Toko</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan alamat lengkap toko">
                @error('alamat') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Koordinat LBS (Latitude & Longitude) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Latitude -->
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">Latitude <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: -5.1476">
                    @error('latitude') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Longitude -->
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">Longitude <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                        placeholder="Contoh: 119.4327">
                    @error('longitude') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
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

<script>
    function toggleJenisSeller(jenis) {
        const blokIndependent = document.getElementById('blok-independent');
        const blokKomunitas = document.getElementById('blok-komunitas');
        const selectIndependent = document.getElementById('user_id_independent');
        const selectKomunitas = document.getElementById('user_id_komunitas');

        if (jenis === 'independent') {
            blokIndependent.classList.remove('hidden');
            blokKomunitas.classList.add('hidden');
            selectIndependent.name = 'user_id';
            selectKomunitas.removeAttribute('name');
        } else {
            blokKomunitas.classList.remove('hidden');
            blokIndependent.classList.add('hidden');
            selectKomunitas.name = 'user_id';
            selectIndependent.removeAttribute('name');
        }

        document.querySelectorAll('input[name="jenis_seller"]').forEach(function (radio) {
            const label = radio.closest('label');
            if (radio.checked) {
                label.classList.add('border-red-500', 'bg-red-50/50');
                label.classList.remove('border-gray-200');
            } else {
                label.classList.remove('border-red-500', 'bg-red-50/50');
                label.classList.add('border-gray-200');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const jenisTerpilih = document.querySelector('input[name="jenis_seller"]:checked');
        toggleJenisSeller(jenisTerpilih ? jenisTerpilih.value : 'independent');
    });
</script>
@endsection
