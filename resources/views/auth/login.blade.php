<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Danwise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f4f8; }
        .input-field { background:#fff; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 16px; width:100%; font-size:14px; transition:all .3s; outline:none; color:#1e293b; }
        .input-field:focus { border-color:#dc2626; box-shadow:0 0 0 4px rgba(220,38,38,.08); }
        .input-field::placeholder { color:#94a3b8; }
        .btn-primary { background:linear-gradient(135deg,#dc2626,#b91c1c); color:white; width:100%; padding:14px; border-radius:12px; font-weight:700; font-size:15px; border:none; cursor:pointer; transition:all .3s; letter-spacing:.3px; }
        .btn-primary:hover { background:linear-gradient(135deg,#b91c1c,#991b1b); transform:translateY(-2px); box-shadow:0 12px 30px -5px rgba(220,38,38,.35); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    {{-- Background Decorations --}}
    <div class="fixed inset-0 z-0">
        <div class="absolute top-[-5%] left-[-5%] w-[45%] h-[45%] rounded-full bg-red-100 blur-[120px] opacity-50"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-[45%] h-[45%] rounded-full bg-red-50 blur-[120px] opacity-60"></div>
        <div class="absolute top-[50%] left-[50%] -translate-x-1/2 -translate-y-1/2 w-[30%] h-[30%] rounded-full bg-white blur-[80px] opacity-70"></div>
    </div>

    <div class="w-full max-w-5xl flex flex-col md:flex-row rounded-3xl overflow-hidden z-10 shadow-2xl shadow-gray-200/60">
        
        {{-- Panel Kiri: Branding (Merah Elegan) --}}
        <div class="hidden md:flex w-5/12 bg-gradient-to-br from-red-700 via-red-600 to-red-800 flex-col items-center justify-center p-12 relative overflow-hidden">
            {{-- Motif Dekorasi di background --}}
            <div class="absolute top-[-10%] right-[-15%] w-48 h-48 rounded-full bg-white/5 border border-white/10"></div>
            <div class="absolute bottom-[-8%] left-[-12%] w-36 h-36 rounded-full bg-white/5 border border-white/10"></div>
            <div class="absolute top-[35%] left-[-8%] w-24 h-24 rounded-full bg-white/5"></div>

            <div class="relative z-10 text-center">
                {{-- Logo Burung Hantu Danwise --}}
                <div class="w-24 h-24 mx-auto rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shadow-xl mb-8 backdrop-blur-sm">
                    <svg viewBox="0 0 100 100" width="52" height="52" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="white" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="50" cy="50" r="46" stroke-width="3" stroke="rgba(255,255,255,0.4)"/>
                        <ellipse cx="50" cy="58" rx="20" ry="24" stroke-width="3" fill="rgba(255,255,255,0.08)"/>
                        <ellipse cx="50" cy="36" rx="16" ry="14" stroke-width="3" fill="rgba(255,255,255,0.08)"/>
                        <circle cx="43" cy="34" r="5" stroke-width="2"/>
                        <circle cx="43" cy="34" r="2.5" fill="white" stroke="none"/>
                        <circle cx="57" cy="34" r="5" stroke-width="2"/>
                        <circle cx="57" cy="34" r="2.5" fill="white" stroke="none"/>
                        <path d="M47 40 L50 43 L53 40" stroke-width="2"/>
                        <polygon points="50,16 51.5,20.5 56,20.5 52.5,23 54,27.5 50,25 46,27.5 47.5,23 44,20.5 48.5,20.5" fill="white" stroke="none"/>
                        <path d="M30 58 Q22 52 25 44 Q32 50 38 56" stroke-width="2" fill="rgba(255,255,255,0.06)"/>
                        <path d="M70 58 Q78 52 75 44 Q68 50 62 56" stroke-width="2" fill="rgba(255,255,255,0.06)"/>
                    </svg>
                </div>

                <h1 class="text-4xl font-black tracking-widest text-white mb-2 uppercase">DANWISE</h1>
                <p class="text-red-200/80 text-sm font-medium tracking-wider uppercase mb-10">Admin Master Portal</p>

                <div class="space-y-4 text-left">
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm border border-white/20 p-4 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Akses Penuh</h3>
                            <p class="text-xs text-red-200/70 mt-0.5">Kelola semua data & komunitas</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm border border-white/20 p-4 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Approval Komunitas</h3>
                            <p class="text-xs text-red-200/70 mt-0.5">Setujui & tolak pendaftaran</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm border border-white/20 p-4 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Data Master</h3>
                            <p class="text-xs text-red-200/70 mt-0.5">Sumber kebenaran satu database</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="w-full md:w-7/12 bg-white p-8 md:p-14 flex flex-col justify-center">
            
            {{-- Logo Mobile --}}
            <div class="md:hidden flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center text-white shadow-md">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h1 class="text-2xl font-extrabold tracking-widest text-gray-900">DANWISE</h1>
            </div>

            <div class="mb-8">
                <div class="inline-flex items-center gap-2 bg-red-50 border border-red-100 text-red-700 px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider mb-4">
                    <i class="fas fa-crown text-[10px]"></i> Admin Master Only
                </div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
                <p class="text-gray-500 text-sm">Masukkan kredensial Admin Pusat Danwise Anda untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                    <i class="fas fa-circle-exclamation text-red-500 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="text-sm font-bold text-red-800">Login Gagal</p>
                        @foreach ($errors->all() as $error)
                            <p class="text-xs text-red-600 mt-1">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 flex items-start gap-3">
                    <i class="fas fa-circle-check text-emerald-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Admin</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="input-field pl-11" placeholder="admin@danwise.id">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" required class="input-field pl-11 pr-12" placeholder="Masukkan password admin">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500">
                    <label for="remember" class="text-sm font-medium text-gray-600 cursor-pointer">Ingat saya selama 30 menit</label>
                </div>

                <button type="submit" class="btn-primary mt-4 flex items-center justify-center gap-2">
                    <i class="fas fa-right-to-bracket"></i>
                    Masuk ke Panel Admin
                </button>

                {{-- Info portal komunitas --}}
                <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-500">Bukan Admin? Pengurus komunitas login melalui:</p>
                    <p class="text-sm font-bold text-red-600 mt-1">
                        <i class="fas fa-link text-xs mr-1"></i> http://localhost:8001/login
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
