@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h3 class="text-base font-bold text-gray-900">Ubah Data User</h3>
            <p class="text-xs text-gray-500 mt-0.5">Ubah informasi akun di bawah ini. Kosongkan password jika tidak ingin diubah.</p>
        </div>
        @if($user->isSeller())
            @if($user->isSellerIndependent())
                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-bold border border-blue-100">
                    <i class="fas fa-store mr-1"></i> Seller Independent
                </span>
            @else
                <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-xs font-bold border border-purple-100">
                    <i class="fas fa-users mr-1"></i> Seller Komunitas: {{ $user->komunitas->nama_komunitas ?? '-' }}
                </span>
            @endif
        @endif
    </div>

    {{-- Info khusus jika user adalah komunitas --}}
    @if($user->role === 'komunitas')
    <div class="mb-5 p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3">
        <i class="fas fa-circle-info text-amber-500 mt-0.5 flex-shrink-0"></i>
        <div>
            <p class="text-sm font-bold text-amber-800">Akun Pengurus Komunitas</p>
            <p class="text-xs text-amber-700 mt-1">
                Akun ini adalah pengurus komunitas yang mendaftar melalui portal komunitas atau dibuat oleh admin.
                Anda juga bisa approve/reject langsung dari halaman <a href="{{ route('dashboard.komunitas.index') }}" class="underline font-bold">Manajemen Komunitas</a>.
            </p>
        </div>
    </div>
    @endif

    <form action="{{ route('dashboard.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <!-- Nama -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Masukkan nama lengkap">
                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="nama@domain.com">
                @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password Baru <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                <input type="password" id="password" name="password"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm"
                    placeholder="Biarkan kosong jika tidak ingin mengubah password">
                @error('password') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Role & Status (Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Role -->
                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-2">Role Pengguna</label>
                    <select id="role" name="role" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                        <option value="buyer"     {{ old('role', $user->role) == 'buyer'     ? 'selected' : '' }}>Buyer (Pembeli)</option>
                        <option value="seller"    {{ old('role', $user->role) == 'seller'    ? 'selected' : '' }}>Seller (Penjual)</option>
                        <option value="komunitas" {{ old('role', $user->role) == 'komunitas' ? 'selected' : '' }}>Komunitas (Pengurus)</option>
                        <option value="admin"     {{ old('role', $user->role) == 'admin'     ? 'selected' : '' }}>Admin (Pengelola)</option>
                    </select>
                    @error('role') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Persetujuan
                    </label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                        <option value="approved" {{ old('status', $user->status) === 'approved' ? 'selected' : '' }}>
                            Approved (Aktif & Bisa Login)
                        </option>
                        <option value="pending" {{ old('status', $user->status) === 'pending' ? 'selected' : '' }}>
                            Pending (Belum Bisa Login)
                        </option>
                        <option value="rejected" {{ old('status', $user->status) === 'rejected' ? 'selected' : '' }}>
                            Rejected (Ditolak)
                        </option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Komunitas Afiliasi (Hanya untuk Seller) -->
            <div id="komunitas-wrapper" style="display: {{ $user->role === 'seller' ? 'block' : 'none' }};">
                <label for="komunitas_id" class="block text-sm font-semibold text-gray-700 mb-2">Afiliasi Komunitas (Opsional)</label>
                <select id="komunitas_id" name="komunitas_id"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-gray-50/50 outline-none transition-all text-sm">
                    <option value="">-- Independent (Tidak Ada Afiliasi) --</option>
                    @foreach($komunitases as $komunitas)
                        <option value="{{ $komunitas->id }}" {{ old('komunitas_id', $user->komunitas_id) == $komunitas->id ? 'selected' : '' }}>
                            {{ $komunitas->nama_komunitas }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mt-1.5">Ubah afiliasi komunitas untuk seller ini. Kosongkan untuk menjadikannya Seller Independent.</p>
                @error('komunitas_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('dashboard.users.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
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
        // Do not call on load if we already set display from backend logic in HTML
    });
</script>
@endsection
