@extends('layouts.komunitas')

@section('title', 'Pusat Bantuan')
@section('page-title', 'Pusat Bantuan')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-12rem)] min-h-[500px]">
    <!-- Chat Header Info -->
    <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-red-600 text-white flex items-center justify-center font-bold shadow-md">
            AD
        </div>
        <div>
            <h3 class="text-sm font-extrabold text-gray-900">Dukungan Admin Pusat</h3>
            <p class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span> Layanan Bantuan Online
            </p>
        </div>
    </div>

    <!-- Messages Window -->
    <div class="flex-1 p-6 overflow-y-auto bg-gray-50/50 space-y-4" id="chat-window">
        @forelse($chats as $chat)
            @php
                $isMe = $chat->pengirim_id === Auth::user()->id;
            @endphp
            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%]">
                    <!-- Name & Time -->
                    <div class="flex items-center gap-1.5 mb-1 px-1 text-[10px] text-gray-400 {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <span class="font-bold text-gray-500">{{ $isMe ? 'Anda' : 'Admin Pusat' }}</span>
                        <span>&bull;</span>
                        <span>{{ $chat->created_at->format('H:i') }}</span>
                    </div>
                    <!-- Bubble -->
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
                <p class="text-xs text-gray-400 mt-1">Mulai percakapan dengan Admin Pusat dengan menulis pesan di bawah.</p>
            </div>
        @endforelse
    </div>

    <!-- Message Form Input -->
    @if(isset($admin))
        <div class="p-4 border-t border-gray-100 bg-white">
            <form action="{{ route('komunitas.send_chat') }}" method="POST" enctype="multipart/form-data" class="flex gap-3 items-end">
                @csrf
                <input type="hidden" name="penerima_id" value="{{ $admin->id }}">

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
                        placeholder="Ketik pertanyaan atau permintaan Anda di sini..."
                        onkeydown="submitOnEnter(event)"></textarea>
                </div>
                
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white w-12 h-12 rounded-xl shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-paper-plane text-sm"></i>
                </button>
            </form>
        </div>
    @else
        <div class="p-4 border-t border-gray-100 bg-gray-50 text-center text-xs text-rose-600 font-semibold">
            Admin Pusat sedang tidak tersedia untuk menerima pesan.
        </div>
    @endif
</div>

<script>
    // Scroll chat window to bottom on load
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
