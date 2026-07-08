@extends('layouts.app')

@section('title', 'Komunitas')
@section('page-title', 'Manajemen Komunitas')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="text-base font-bold text-gray-900">Daftar Komunitas</h3>
        <p class="text-xs text-gray-500 mt-0.5">Kelola data komunitas dan forum pendaftaran di platform Danwise</p>
    </div>
    <a href="{{ route('dashboard.komunitas.create') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Komunitas</span>
    </a>
</div>

@if($pendingCommunities->isNotEmpty())
<div class="mb-8">
    <div class="mb-4">
        <h3 class="text-sm font-extrabold text-amber-600 flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
            Persetujuan Pendaftaran Komunitas Baru
        </h3>
        <p class="text-xs text-gray-500 mt-0.5">Daftar calon komunitas kampus yang membutuhkan persetujuan SK Organisasi oleh Admin Pusat</p>
    </div>

    <div class="bg-amber-50/20 border border-amber-200/60 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-amber-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Nama Komunitas</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Ketua / Penanggungjawab</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">SK Organisasi</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-700">Aksi Persetujuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($pendingCommunities as $userPending)
                    <tr class="hover:bg-amber-50/10 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $userPending->komunitas->nama_komunitas ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $userPending->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $userPending->email }}
                        </td>
                        <td class="px-6 py-4">
                            @if($userPending->komunitas && $userPending->komunitas->sk_organisasi)
                                <a href="{{ asset('storage/' . $userPending->komunitas->sk_organisasi) }}" target="_blank"
                                    class="inline-flex items-center gap-1.5 text-xs text-red-700 bg-red-50 hover:bg-red-100 font-bold px-3 py-1.5 rounded-xl transition-all">
                                    <i class="fas fa-file-pdf"></i> Lihat SK
                                </a>
                            @else
                                <span class="text-xs text-gray-400 italic">Tidak ada SK</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('dashboard.komunitas.approve', $userPending->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs shadow-md shadow-emerald-600/10 transition-all flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('dashboard.komunitas.reject', $userPending->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak pendaftaran komunitas ini?')">
                                    @csrf
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs shadow-md shadow-rose-600/10 transition-all flex items-center gap-1">
                                        <i class="fas fa-times-circle"></i> Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Komunitas</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($komunitas as $item)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 font-mono">#{{ $item->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-red-600"></span>
                            {{ $item->nama_komunitas }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-lg">
                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="inline-flex items-center justify-center gap-3">
                            <a href="{{ route('dashboard.komunitas.edit', $item->id) }}" class="text-gray-600 hover:text-red-600 transition-colors flex items-center gap-1">
                                <i class="fas fa-edit text-xs"></i> <span>Edit</span>
                            </a>
                            <form action="{{ route('dashboard.komunitas.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus komunitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors flex items-center gap-1">
                                    <i class="fas fa-trash-can text-xs"></i> <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-400">
                        <i class="fas fa-users-rectangle text-4xl text-gray-200 mb-3 block"></i>
                        Tidak ada data komunitas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($komunitas->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $komunitas->links() }}
    </div>
    @endif
</div>
@endsection
