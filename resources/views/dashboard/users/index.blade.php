@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Manajemen Users')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="text-base font-bold text-gray-900">Daftar Pengguna</h3>
        <p class="text-xs text-gray-500 mt-0.5">Kelola data pembeli, penjual, dan administrator</p>
    </div>
    <a href="{{ route('dashboard.users.create') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah User</span>
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Role & Afiliasi</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">#{{ $user->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col gap-1 items-start">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($user->role == 'admin') bg-red-50 text-red-800
                                @elseif($user->role == 'seller') bg-blue-50 text-blue-800
                                @elseif($user->role == 'komunitas') bg-purple-50 text-purple-800
                                @else bg-gray-50 text-gray-700
                                @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                            @if($user->isSeller())
                                @if($user->isSellerIndependent())
                                    <span class="text-[10px] text-gray-500 font-semibold"><i class="fas fa-user text-gray-400"></i> Independent</span>
                                @else
                                    <span class="text-[10px] text-purple-600 font-semibold"><i class="fas fa-users text-purple-400"></i> Kom: {{ $user->komunitas->nama_komunitas ?? 'Unknown' }}</span>
                                @endif
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($user->status === 'approved') bg-emerald-50 text-emerald-800
                            @elseif($user->status === 'rejected') bg-rose-50 text-rose-800
                            @else bg-amber-50 text-amber-800
                            @endif">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                @if($user->status === 'approved') bg-emerald-500 
                                @elseif($user->status === 'rejected') bg-rose-500
                                @else bg-amber-500 
                                @endif"></span>
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="inline-flex items-center justify-center gap-3">
                            <a href="{{ route('dashboard.users.edit', $user->id) }}" class="text-gray-600 hover:text-red-600 transition-colors flex items-center gap-1">
                                <i class="fas fa-edit text-xs"></i> <span>Edit</span>
                            </a>
                            @if(Auth::id() !== $user->id)
                            <form action="{{ route('dashboard.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors flex items-center gap-1">
                                    <i class="fas fa-trash-can text-xs"></i> <span>Hapus</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">
                        <i class="fas fa-users text-4xl text-gray-200 mb-3 block"></i>
                        Tidak ada data user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
