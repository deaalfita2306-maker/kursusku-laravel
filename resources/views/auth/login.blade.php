<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AcademicMonitor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        magenta: {
                            50:  '#fdf2f8',
                            100: '#fce7f3',
                            200: '#fbcfe8',
                            300: '#f9a8d4',
                            400: '#f472b6',
                            500: '#ec4899',
                            600: '#db2777',
                            700: '#be185d',
                            800: '#9d174d',
                            900: '#831843',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex">
        
        <!-- BAGIAN KIRI: Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-magenta-800 via-magenta-700 to-magenta-900 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-96 h-96 bg-magenta-500 rounded-full filter blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-magenta-400 rounded-full filter blur-3xl translate-x-1/2 translate-y-1/2"></div>
            </div>

            <div class="relative z-10 flex flex-col justify-between p-12 w-full">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-magenta-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <span class="text-white text-2xl font-bold">AcademicMonitor</span>
                </div>

                <div class="space-y-6">
                    <div class="inline-block px-4 py-2 bg-magenta-600/30 rounded-full border border-magenta-500/30">
                        <span class="text-magenta-100 text-sm font-medium">🎓 WORKSPACE AKADEMIK</span>
                    </div>
                    <h1 class="text-5xl font-bold text-white leading-tight">
                        Setiap kelas.<br>
                        Setiap progres.<br>
                        <span class="text-magenta-300">Lebih terarah.</span>
                    </h1>
                    <p class="text-magenta-100 text-lg max-w-md">
                        Kelola presensi, tugas, nilai, dan perkembangan mahasiswa melalui dashboard yang terintegrasi.
                    </p>

                    <div class="bg-magenta-900/50 backdrop-blur-sm rounded-xl p-6 border border-magenta-600/30 max-w-md">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-white font-semibold text-sm">📊 RINGKASAN KELAS</span>
                            <span class="text-magenta-300 text-sm">+ Aktif</span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3 bg-magenta-800/50 rounded-lg p-3">
                                <div class="w-8 h-8 bg-magenta-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <p class="text-white text-sm font-medium">Presensi QR</p>
                                    <p class="text-magenta-300 text-xs">Scan untuk presensi</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3 bg-magenta-800/50 rounded-lg p-3">
                                <div class="w-8 h-8 bg-magenta-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-white text-sm font-medium">Nilai dan Tugas</p>
                                    <p class="text-magenta-300 text-xs">Pantau nilai real-time</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-magenta-300 text-sm">© 2026 AcademicMonitor</div>
            </div>
        </div>

        <!-- BAGIAN KANAN: Form Login -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-md">
                
                <a href="/" class="inline-flex items-center text-sm text-gray-500 hover:text-magenta-600 mb-8">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali ke Beranda
                </a>

                <div class="text-right mb-6">
                    <a href="#" class="text-sm text-magenta-600 hover:text-magenta-700 font-medium">Portal Mahasiswa →</a>
                </div>

                <div class="mb-8">
                    <span class="inline-block px-4 py-1 bg-magenta-50 text-magenta-700 text-xs font-semibold rounded-full border border-magenta-200">
                        AKSES ADMINISTRATOR & DOSEN
                    </span>
                </div>

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat datang 👋</h2>
                    <p class="text-gray-500 text-sm">Masuk ke dashboard Anda untuk mengelola aktivitas pembelajaran.</p>
                </div>

                @if(session('error'))
                    <div class="mb-4 p-3 bg-magenta-50 border-l-4 border-magenta-500 text-magenta-700 text-sm rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}" class="space-y-5">
                    @csrf
                    
                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                name="username" 
                                required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 transition"
                                placeholder="Masukkan username"
                            >
                        </div>
                    </div>

                    <!-- Password dengan Fitur Lihat/Sembunyikan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <!-- Ikon Gembok Kiri -->
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            
                            <!-- Input Password -->
                            <input 
                                type="password" 
                                name="password" 
                                id="password"
                                required
                                class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 transition"
                                placeholder="Masukkan password"
                            >
                            
                            <!-- Tombol Toggle Mata (Kanan) -->
                            <button 
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-magenta-600 hover:text-magenta-800 focus:outline-none transition-colors"
                                title="Lihat Password"
                            >
                                <!-- Ikon Mata Terbuka (Muncul saat password terlihat) -->
                                <svg id="eyeOpen" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                
                                <!-- Ikon Mata Dicoret (Muncul default saat password tersembunyi) -->
                                <svg id="eyeClosed" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="remember_me" class="w-4 h-4 text-magenta-600 border-gray-300 rounded focus:ring-magenta-500">
                            <span class="text-sm text-gray-600">Ingat saya</span>
                        </label>
                        <a href="{{ route('forgot-password') }}" class="text-sm text-magenta-600 hover:text-magenta-700 font-medium">
                            Lupa password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full bg-magenta-600 hover:bg-magenta-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2 shadow-md hover:shadow-lg"
                    >
                        <span>Masuk ke Dashboard</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </button>
                </form>

                <div class="my-6 flex items-center">
                    <div class="flex-1 border-t border-gray-200"></div>
                    <span class="px-3 text-sm text-gray-400">atau masuk sebagai</span>
                    <div class="flex-1 border-t border-gray-200"></div>
                </div>

                <!-- Mahasiswa Login -->
                <a href="#" class="flex items-center justify-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-magenta-500 hover:bg-magenta-50 transition group">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center group-hover:bg-magenta-100">
                        <svg class="w-5 h-5 text-gray-600 group-hover:text-magenta-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 14zm0 0L6.16 10.578a12.083 12.083 0 00-.665 6.479A11.952 11.952 0 0112 14z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-semibold text-gray-800 group-hover:text-magenta-700">Mahasiswa</p>
                        <p class="text-xs text-gray-500">Masuk sebagai mahasiswa untuk melihat progres & presensi QR</p>
                    </div>
                    <svg class="w-5 h-5 text-magenta-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>

                <div class="text-center mt-6">
                    <a href="{{ route('forgot-password') }}" class="text-sm text-magenta-600 hover:text-magenta-700">
                        🔑 Lupa username atau password
                    </a>
                </div>

                <div class="mt-8 text-center text-xs text-gray-400">
                    © 2026 AcademicMonitor — Dibuat dengan 💗 untuk Pendidikan Indonesia
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT FITUR LIHAT/SEMBUNYIKAN PASSWORD -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            
            if (passwordInput.type === 'password') {
                // Ubah jadi text agar terlihat
                passwordInput.type = 'text';
                // Tampilkan ikon mata terbuka, sembunyikan mata dicoret
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            } else {
                // Ubah kembali jadi password agar tersembunyi
                passwordInput.type = 'password';
                // Tampilkan ikon mata dicoret, sembunyikan mata terbuka
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>