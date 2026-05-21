@extends('layouts.app')

@section('title', 'Tokos')
@section('page-title', 'Tokos')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h3 class="text-lg font-semibold text-gray-800">Daftar Tokos</h3>
    <a href="{{ route('dashboard.tokos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus mr-2"></i>Tambah Toko
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Toko</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemilik</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($tokos as $toko)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $toko->id }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $toko->nama_toko }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $toko->user->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $toko->alamat }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($toko->status_verifikasi)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Terverifikasi</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Belum Terverifikasi</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    @if(!$toko->status_verifikasi)
                        <form action="{{ route('dashboard.tokos.verifikasi', $toko->id) }}" method="POST" class="inline mr-2">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-900">
                                <i class="fas fa-check"></i> Verifikasi
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('dashboard.tokos.edit', $toko->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('dashboard.tokos.destroy', $toko->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">
        {{ $tokos->links() }}
    </div>
</div>
@endsection

