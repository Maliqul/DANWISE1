@extends('layouts.app')

@section('title', 'Tambah Komunitas')
@section('page-title', 'Tambah Komunitas')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Form Pendaftaran Komunitas (By Admin)</h3>
        <p class="text-xs text-gray-500 mt-0.5">Komunitas yang ditambahkan via form ini akan otomatis disetujui (Approved) dan langsung bisa digunakan untuk login.</p>
    </div>

    <form action="{{ route('dashboard.komunitas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="space-y-8">
            <!-- Bagian 1: Data Komunitas -->
            <div>
                <h4 class="text-sm font-bold text-red-600 mb-4 border-b border-gray-100 pb-2">1. Profil Komunitas</h4>
                <div class="space-y-5">
                    <div>
                        <label for="nama_komunitas" class="block text-sm font-semibold text-gray-700 mb-2">Nama Komunitas</label>
                        <input type="text" id="nama_komunitas" name="nama_komunitas" value="{{ old('nama_komunitas') }}" required
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                            placeholder="Contoh: BEM Fakultas Teknik">
                        @error('nama_komunitas') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ketua" class="block text-sm font-semibold text-gray-700 mb-2">Nama Ketua / Penanggung Jawab</label>
                        <input type="text" id="ketua" name="ketua" value="{{ old('ketua') }}" required
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                            placeholder="Nama lengkap ketua">
                        @error('ketua') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                            placeholder="Penjelasan singkat mengenai komunitas...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="sk_organisasi" class="block text-sm font-semibold text-gray-700 mb-2">Upload SK Organisasi (Opsional jika via Admin)</label>
                        <input type="file" id="sk_organisasi" name="sk_organisasi" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl bg-gray-50/50 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                        <p class="text-[10px] text-gray-400 mt-1.5">Format: PDF, JPG, PNG (Maks: 5MB)</p>
                        @error('sk_organisasi') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Akun Login -->
            <div>
                <h4 class="text-sm font-bold text-red-600 mb-4 border-b border-gray-100 pb-2">2. Akun Login Portal</h4>
                <p class="text-xs text-gray-500 mb-4">Akun ini akan digunakan oleh komunitas untuk masuk ke Portal Komunitas.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                            placeholder="Email komunitas">
                        @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password Login</label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                            placeholder="Minimal 8 karakter">
                        @error('password') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-6 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan & Buat Komunitas</span>
                </button>
                <a href="{{ route('dashboard.komunitas.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
