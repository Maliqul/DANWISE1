@extends('layouts.app')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-base font-bold text-gray-900">Form User Baru</h3>
        <p class="text-xs text-gray-500 mt-0.5">Isi data di bawah ini untuk menambahkan user baru ke database</p>
    </div>

    <form action="{{ route('dashboard.users.store') }}" method="POST">
        @csrf
        <div class="space-y-6">
            <!-- Nama -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan nama lengkap">
                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="nama@domain.com">
                @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Min. 8 karakter">
                @error('password') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Role & Status (Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Role -->
                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-2">Role Pengguna</label>
                    <select id="role" name="role" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                        <option value="buyer" {{ old('role') == 'buyer' ? 'selected' : '' }}>Buyer (Pembeli)</option>
                        <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Seller (Penjual)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
                    </select>
                    @error('role') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <!--<div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status Persetujuan</label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                        <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved (Aktif)</option>
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                <div>-->
            </div>

            <!-- Komunitas Afiliasi (Hanya untuk Seller Komunitas) -->
            <div id="komunitas-wrapper" style="display: none;">
                <label for="komunitas_id" class="block text-sm font-semibold text-gray-700 mb-2">Afiliasi Komunitas (Opsional)</label>
                <select id="komunitas_id" name="komunitas_id"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    <option value="">-- Independent (Tidak Ada Afiliasi) --</option>
                    @foreach($komunitases as $komunitas)
                        <option value="{{ $komunitas->id }}" {{ old('komunitas_id') == $komunitas->id ? 'selected' : '' }}>
                            {{ $komunitas->nama_komunitas }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mt-1.5">Pilih komunitas jika seller ini bernaung di bawah komunitas tertentu. Jika tidak, biarkan kosong.</p>
                @error('komunitas_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan User</span>
                </button>
                <a href="{{ route('dashboard.users.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const komunitasWrapper = document.getElementById('komunitas-wrapper');

        function toggleKomunitas() {
            if (roleSelect.value === 'seller') {
                komunitasWrapper.style.display = 'block';
            } else {
                komunitasWrapper.style.display = 'none';
            }
        }

        roleSelect.addEventListener('change', toggleKomunitas);
        toggleKomunitas(); // Jalankan saat load
    });
</script>
@endsection
