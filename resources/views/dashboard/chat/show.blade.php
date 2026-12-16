@extends('layouts.app')

@section('title', 'Pesan')
@section('page-title', 'Percakapan dengan ' . ($lawanBicara->komunitas->nama_komunitas ?? $lawanBicara->name))

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-12rem)] min-h-[500px]">
    <!-- Header Percakapan -->
    <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex items-center gap-3">
        <a href="{{ route('dashboard.chat.index') }}" class="w-9 h-9 rounded-lg bg-white border border-gray-200 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-gray-500 flex items-center justify-center transition-all shadow-sm flex-shrink-0">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold border border-red-200">
            {{ substr($lawanBicara->komunitas->nama_komunitas ?? $lawanBicara->name, 0, 1) }}
        </div>
        <div>
            <h3 class="text-sm font-extrabold text-gray-900">{{ $lawanBicara->komunitas->nama_komunitas ?? $lawanBicara->name }}</h3>
            <p class="text-[10px] text-gray-400 font-semibold">{{ $lawanBicara->name }} &bull; Komunitas</p>
        </div>
    </div>

    <!-- Jendela Pesan -->
    <div class="flex-1 p-6 overflow-y-auto bg-gray-50/50 space-y-4" id="chat-window">
        @forelse($chats as $chat)
            @php
                $isMe = $chat->pengirim_id === Auth::user()->id;
            @endphp
            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%]">
                    <div class="flex items-center gap-1.5 mb-1 px-1 text-[10px] text-gray-400 {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <span class="font-bold text-gray-500">{{ $isMe ? 'Anda' : ($lawanBicara->komunitas->nama_komunitas ?? $lawanBicara->name) }}</span>
                        <span>&bull;</span>
                        <span>{{ $chat->created_at->format('H:i') }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl text-sm shadow-sm
                        {{ $isMe
                            ? 'bg-gradient-to-br from-red-600 to-red-700 text-white rounded-tr-none'
                            : 'bg-white text-gray-800 border border-gray-150 rounded-tl-none' }}">
                        @if($chat->lampiran)
                            @if($chat->isGambar())
                                <a href="{{ $chat->lampiran_url }}" target="_blank" class="block mb-2">
                                    <img src="{{ $chat->lampiran_url }}" alt="Lampiran gambar" class="rounded-xl max-w-full max-h-64 object-cover border {{ $isMe ? 'border-white/30' : 'border-gray-200' }}">
                                </a>
                            @else
                                <a href="{{ $chat->lampiran_url }}" target="_blank"
                                   class="flex items-center gap-2 mb-2 px-3 py-2 rounded-xl {{ $isMe ? 'bg-white/15 hover:bg-white/25' : 'bg-gray-100 hover:bg-gray-200' }} transition-colors">
                                    <i class="fas fa-file-arrow-down"></i>
                                    <span class="truncate text-xs font-semibold">{{ basename($chat->lampiran) }}</span>
                                </a>
                            @endif
                        @endif
                        @if($chat->pesan)
                            <div>{{ $chat->pesan }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="h-full flex flex-col items-center justify-center text-gray-400 py-12">
                <i class="far fa-comments text-5xl text-gray-200 mb-3 block"></i>
                <p class="text-sm font-semibold">Belum ada pesan.</p>
                <p class="text-xs text-gray-400 mt-1">Mulai percakapan dengan menulis pesan di bawah.</p>
            </div>
        @endforelse
    </div>

    <!-- Form Kirim Pesan -->
    <div class="p-4 border-t border-gray-100 bg-white">
        <form action="{{ route('dashboard.chat.send', $lawanBicara->id) }}" method="POST" enctype="multipart/form-data" class="flex gap-3 items-end">
            @csrf
            <label class="w-12 h-12 rounded-xl border border-gray-250 bg-gray-50 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-gray-500 flex items-center justify-center cursor-pointer transition-all flex-shrink-0" title="Lampirkan gambar/file">
                <i class="fas fa-paperclip"></i>
                <input type="file" name="lampiran" class="hidden"
                       accept=".jpeg,.jpg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx"
                       onchange="document.getElementById('lampiran-name').textContent = this.files[0] ? this.files[0].name : ''">
            </label>
            <div class="flex-1">
                <p id="lampiran-name" class="text-[11px] text-red-600 font-semibold mb-1 truncate"></p>
                <textarea name="pesan" rows="1"
                    class="w-full px-4 py-3 border border-gray-250 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none text-sm transition-all resize-none shadow-inner"
                    placeholder="Ketik balasan Anda di sini..."
                    onkeydown="submitOnEnter(event)"></textarea>
            </div>
            <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white w-12 h-12 rounded-xl shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center justify-center flex-shrink-0">
                <i class="fas fa-paper-plane text-sm"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var chatWindow = document.getElementById("chat-window");
        if (chatWindow) {
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }
    });

    function submitOnEnter(event) {
        if (event.key === "Enter" && !event.shiftKey) {
            event.preventDefault();
            event.target.form.submit();
        }
    }
</script>
@endsection
