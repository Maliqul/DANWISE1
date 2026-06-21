@extends('layouts.app')

@section('title', 'Edit Komunitas')
@section('page-title', 'Edit Komunitas')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Ubah Data Komunitas</h3>
        <p class="text-xs text-gray-500 mt-0.5">Ubah informasi nama dan deskripsi komunitas di bawah ini</p>
    </div>

    <form action="{{ route('dashboard.komunitas.update', $komunitas->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <!-- Nama Komunitas -->
            <div>
                <label for="nama_komunitas" class="block text-sm font-semibold text-gray-700 mb-2">Nama Komunitas</label>
                <input type="text" id="nama_komunitas" name="nama_komunitas" value="{{ old('nama_komunitas', $komunitas->nama_komunitas) }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan nama komunitas">
                @error('nama_komunitas') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Komunitas</label>
                <textarea id="deskripsi" name="deskripsi" rows="6" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Jelaskan deskripsi singkat, visi, misi, atau peraturan di komunitas ini...">{{ old('deskripsi', $komunitas->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('dashboard.komunitas.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
