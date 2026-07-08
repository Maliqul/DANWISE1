<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Komunitas - Danwise Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
        }

        .input-field {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            width: 100%;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
            color: #1e293b;
        }
        
        .input-field:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
        }

        .file-input {
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            font-size: 13px;
            background: #f8fafc;
            transition: all 0.3s ease;
            cursor: pointer;
            color: #64748b;
        }
        
        .file-input:hover, .file-input:focus {
            border-color: #dc2626;
            background: #fef2f2;
            color: #dc2626;
        }

        .btn-primary {
            background: #dc2626;
            color: white;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(220, 38, 38, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Background Elements -->
    <div class="absolute top-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-red-100 blur-[100px] opacity-60 z-0"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-red-50 blur-[100px] opacity-60 z-0"></div>

    <div class="w-full max-w-6xl flex flex-col md:flex-row rounded-3xl overflow-hidden glass-panel z-10 max-h-[95vh]">
        
        <!-- Panel Kiri: Info & Instruksi -->
        <div class="hidden md:flex w-5/12 bg-gray-50 flex-col items-center justify-center p-12 border-r border-gray-100 relative overflow-hidden">
            <!-- Dekorasi Garis -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-600 to-red-400"></div>
            
            <div class="text-center mb-8">
                <div class="w-20 h-20 mx-auto rounded-2xl bg-white border border-gray-200 flex items-center justify-center shadow-md mb-6">
                    <i class="fas fa-users-viewfinder text-3xl text-red-600"></i>
                </div>
                <h1 class="text-3xl font-extrabold tracking-widest text-gray-900 mb-2">DANWISE</h1>
                <p class="text-sm font-semibold text-red-600 uppercase tracking-wider">Portal Registrasi Komunitas</p>
            </div>

            <div class="w-full max-w-xs space-y-6">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2">Alur Pendaftaran</h3>
                
                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 font-bold flex items-center justify-center flex-shrink-0">1</div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Isi Formulir</p>
                        <p class="text-xs text-gray-500 mt-1">Lengkapi data komunitas, ketua, email, dan password Anda.</p>
                    </div>
                </div>
                
                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 font-bold flex items-center justify-center flex-shrink-0">2</div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Upload SK Organisasi</p>
                        <p class="text-xs text-gray-500 mt-1">Lampirkan SK resmi dari Universitas / Dekanat.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 font-bold flex items-center justify-center flex-shrink-0">3</div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Tunggu Persetujuan</p>
                        <p class="text-xs text-gray-500 mt-1">Admin Pusat akan memvalidasi data Anda.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 font-bold flex items-center justify-center flex-shrink-0">4</div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Akses Penuh</p>
                        <p class="text-xs text-gray-500 mt-1">Login dan mulai kelola lapak anggota komunitas Anda.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Pendaftaran -->
        <div class="w-full md:w-7/12 bg-white p-8 md:p-12 overflow-y-auto">
            
            <div class="md:hidden flex items-center justify-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center text-white">
                    <i class="fas fa-users-viewfinder"></i>
                </div>
                <h1 class="text-2xl font-extrabold tracking-widest text-gray-900">DANWISE</h1>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Daftar Komunitas Baru</h2>
                <p class="text-sm text-gray-500 mt-1">Silakan isi formulir di bawah ini dengan data yang valid.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                    <i class="fas fa-circle-exclamation text-red-500 mt-0.5"></i>
                    <div>
                        <p class="text-sm font-bold text-red-800">Gagal mendaftar:</p>
                        <ul class="mt-1 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-xs text-red-600">• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('register.komunitas') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Komunitas <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_komunitas" value="{{ old('nama_komunitas') }}" required class="input-field" placeholder="BEM, HIMA, dll">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ketua <span class="text-red-500">*</span></label>
                        <input type="text" name="ketua" value="{{ old('ketua') }}" required class="input-field" placeholder="Nama Lengkap Ketua">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Perwakilan <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input-field" placeholder="email@domain.com">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required class="input-field" placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" required class="input-field" placeholder="Ketik ulang password">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Upload SK Organisasi <span class="text-red-500">*</span></label>
                    <input type="file" name="sk_organisasi" required accept=".pdf,.jpg,.jpeg,.png" class="file-input">
                    <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle mr-1"></i> Format: PDF, JPG, PNG. Maksimal ukuran 2MB.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Singkat (Opsional)</label>
                    <textarea name="deskripsi" rows="2" class="input-field" placeholder="Jelaskan secara singkat profil komunitas ini...">{{ old('deskripsi') }}</textarea>
                </div>

                <button type="submit" class="btn-primary mt-2 flex justify-center items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                </button>

                <div class="text-center pt-4 border-t border-gray-100 mt-6">
                    <p class="text-sm text-gray-500">
                        Sudah punya akun komunitas? 
                        <a href="{{ route('login') }}" class="font-bold text-red-600 hover:text-red-800 hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
