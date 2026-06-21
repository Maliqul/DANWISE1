@extends('layouts.app')

@section('title', 'Komunitas')
@section('page-title', 'Manajemen Komunitas')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h3 class="text-base font-bold text-gray-900">Daftar Komunitas</h3>
        <p class="text-xs text-gray-500 mt-0.5">Kelola data komunitas dan forum diskusi di platform Danwise</p>
    </div>
    <a href="{{ route('dashboard.komunitas.create') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Komunitas</span>
    </a>
</div>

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
