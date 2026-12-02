<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AcademicMonitor - KursusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        teal: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-text {
            background: linear-gradient(135deg, #5eead4 0%, #14b8a6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-white">
    <div class="flex min-h-screen">
        <!-- Left Panel - Dark Teal Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-teal-950 via-teal-900 to-teal-800 text-white p-16 flex-col justify-between relative overflow-hidden">
            
            <!-- Animated Background Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute top-20 left-20 w-64 h-64 bg-teal-400 rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>
                <div class="absolute bottom-40 right-10 w-96 h-96 bg-teal-500 rounded-full blur-3xl opacity-10 animate-float"></div>
                <div class="absolute top-1/2 left-1/3 w-48 h-48 bg-teal-300 rounded-full blur-3xl opacity-10"></div>
                
                <!-- Grid Pattern -->
                <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 30px 30px;"></div>
            </div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center gap-3 mb-16">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">AcademicMonitor</span>
                </div>

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 bg-teal-800/50 border border-teal-600/50 rounded-full px-4 py-2 mb-8 w-fit">
                    <div class="w-2 h-2 bg-teal-400 rounded-full animate-pulse"></div>
                    <span class="text-xs font-semibold tracking-wider uppercase">Workspace Akademik</span>
                </div>

                <!-- Headline -->
                <h1 class="text-6xl font-bold leading-tight mb-6">
                    Setiap kelas.<br>
                    Setiap progres.<br>
                    <span class="gradient-text">Lebih terarah.</span>
                </h1>

                <p class="text-teal-100 text-base leading-relaxed max-w-md mb-12">
                    Kelola presensi, tugas, nilai, dan perkembangan mahasiswa melalui dashboard yang terintegrasi.
                </p>
<<<<<<< HEAD

                <!-- Feature Cards -->
                <div class="glass-card rounded-2xl p-6 max-w-sm animate-float">
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-teal-200">Ringkasan Kelas</span>
                        <span class="text-xs bg-teal-500/30 border border-teal-400/50 text-teal-200 px-3 py-1 rounded-full">● Aktif</span>
=======
                <div class="hero-cta">
                    <a href="#katalog" class="btn btn-primary">Lihat Katalog Kursus</a>
                    @auth
                        @if (auth()->user()->isStaff())
                            <a href="{{ route('enrollments.create') }}" class="btn btn-outline">Pendaftaran Online</a>
                        @else
                            <a href="{{ route('courses.index') }}" class="btn btn-outline">Daftar Kursus</a>
                        @endif
                    @else
                        <a href="{{ route('pendaftaran') }}" class="btn btn-outline">Pendaftaran Online</a>
                    @endauth
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-num">6+</span>
                        <span class="stat-label">Pilihan Kursus Relevan</span>
>>>>>>> 2583089 (uas-pertemuan-15)
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 bg-teal-900/50 rounded-xl p-3 border border-teal-700/30 hover:border-teal-500/50 transition-colors">
                            <div class="w-10 h-10 bg-teal-500 rounded-lg flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold">Presensi QR</p>
                                <p class="text-xs text-teal-200">Scan untuk presensi</p>
                            </div>
                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        
                        <div class="flex items-center gap-3 bg-teal-900/50 rounded-xl p-3 border border-teal-700/30 hover:border-teal-500/50 transition-colors">
                            <div class="w-10 h-10 bg-teal-600 rounded-lg flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold">Nilai dan Tugas</p>
                                <p class="text-xs text-teal-200">Monitoring nilai mahasiswa</p>
                            </div>
                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-teal-300/70">
                Academic Monitor © 2026
            </div>
        </div>

        <!-- Right Panel - Home Content -->
        <div class="w-full lg:w-1/2 flex flex-col">
            <!-- Top Bar -->
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <a href="#" class="text-sm text-gray-500 hover:text-teal-700 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
                <a href="#" class="text-sm text-teal-700 hover:text-teal-800 font-medium flex items-center gap-1 transition-colors">
                    Portal Mahasiswa
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>

            <!-- Content -->
            <div class="flex-1 flex items-center justify-center p-8">
                <div class="w-full max-w-md">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 bg-teal-50 border border-teal-200 rounded-full px-4 py-1.5 mb-6">
                        <span class="text-xs font-semibold text-teal-700 uppercase tracking-wider">Akses Administrator & Dosen</span>
                    </div>

                    <h2 class="text-4xl font-bold text-gray-900 mb-3">
                        Selamat datang <span class="inline-block animate-bounce">👋</span>
                    </h2>
                    <p class="text-gray-500 text-sm mb-10">
                        Masuk ke dashboard Anda untuk mengelola aktivitas pembelajaran.
                    </p>

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- Username -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input type="text" name="username" value="{{ old('username') }}" 
                                       placeholder="Masukkan username" required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm transition-all">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input type="password" name="password" id="password" 
                                       placeholder="Masukkan password" required
                                       class="w-full pl-10 pr-20 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm transition-all">
                                <button type="button" onclick="togglePassword()" 
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-teal-600 text-sm font-semibold hover:text-teal-700 px-2 py-1 rounded hover:bg-teal-50 transition-colors">
                                    Lihat
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                <span class="text-gray-600">Ingat saya</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="text-teal-600 hover:text-teal-700 font-medium">
                                Lupa password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-3.5 rounded-lg transition-all text-sm shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]">
                            Masuk ke Dashboard →
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-3 bg-white text-gray-400">atau masuk sebagai</span>
                        </div>
                    </div>

                    <!-- Student Link -->
                    <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-teal-200 transition-all group">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-100 to-teal-50 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 text-sm">Mahasiswa</p>
                            <p class="text-xs text-gray-500">Masuk sebagai mahasiswa untuk melihat progres & presensi QR</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-teal-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <!-- Footer -->
                    <div class="mt-8 text-center">
                        <a href="{{ route('password.request') }}" class="text-xs text-gray-400 hover:text-teal-600 flex items-center justify-center gap-1 transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            Atur ulang password Anda di sini
                        </a>
                    </div>

                    <p class="text-center text-xs text-gray-400 mt-8">
                        © 2026 Academic Monitor
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = event.target;
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        }
    </script>
</body>
</html>