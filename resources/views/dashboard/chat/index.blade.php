@extends('layouts.app')

@section('title', 'Pesan')
@section('page-title', 'Pesan Komunitas')

@section('content')
<div class="mb-6">
    <h3 class="text-base font-bold text-gray-900">Kotak Masuk</h3>
    <p class="text-xs text-gray-500 mt-0.5">Daftar semua Komunitas. Klik untuk memulai atau melanjutkan percakapan.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @forelse($percakapans as $item)
        <a href="{{ route('dashboard.chat.show', $item['user']->id) }}"
           class="flex items-center gap-4 px-6 py-4 border-b border-gray-100 last:border-b-0 hover:bg-gray-50/50 transition-colors">
            <div class="w-11 h-11 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold flex-shrink-0 border border-red-200">
                {{ substr($item['user']->komunitas->nama_komunitas ?? $item['user']->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-sm font-bold text-gray-900 truncate">
                        {{ $item['user']->komunitas->nama_komunitas ?? $item['user']->name }}
                    </p>
                    @if($item['pesan_terakhir'])
                        <span class="text-[11px] text-gray-400 flex-shrink-0">{{ $item['pesan_terakhir']->created_at->diffForHumans() }}</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 truncate mt-0.5">
                    @if($item['pesan_terakhir'])
                        @if($item['pesan_terakhir']->lampiran)
                            <i class="fas {{ $item['pesan_terakhir']->isGambar() ? 'fa-image' : 'fa-paperclip' }} mr-1"></i>
                            {{ $item['pesan_terakhir']->pesan ?: ($item['pesan_terakhir']->isGambar() ? 'Mengirim gambar' : 'Mengirim file') }}
                        @else
                            {{ $item['pesan_terakhir']->pesan }}
                        @endif
                    @else
                        Belum ada pesan.
                    @endif
                </p>
            </div>
            @if($item['belum_dibaca'] > 0)
                <span class="bg-red-600 text-white text-[11px] font-bold w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0">
                    {{ $item['belum_dibaca'] }}
                </span>
            @endif
        </a>
    @empty
        <div class="px-6 py-16 text-center text-sm text-gray-400">
            <i class="far fa-comments text-4xl text-gray-200 mb-3 block"></i>
            Belum ada percakapan dari Komunitas.
        </div>
    @endforelse
</div>
@endsection
