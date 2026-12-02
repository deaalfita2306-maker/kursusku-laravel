<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KurusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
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
<body class="flex h-screen font-sans">

    {{-- ==================== LEFT PANEL (Magenta) ==================== --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 text-white flex-col justify-between p-12 relative overflow-hidden">

        {{-- Decorative circles --}}
        <div class="absolute -top-20 -right-20 w-72 h-72 bg-brand-600 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-48 h-48 bg-brand-500 rounded-full opacity-10 blur-2xl"></div>

        {{-- Logo --}}
        <div class="relative z-10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-brand-800 font-bold text-lg">
                    📋
                </div>
                <span class="text-xl font-semibold tracking-wide">AcademicMonitor</span>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="relative z-10 max-w-md">
            <div class="inline-flex items-center gap-2 bg-white/15 border border-white/25 px-4 py-1.5 rounded-full text-xs font-semibold tracking-widest uppercase mb-8">
                🎓 Workspace Akademik
            </div>

            <h1 class="text-5xl font-bold leading-tight mb-6">
                Setiap kelas.<br>
                Setiap progres.<br>
                <span class="text-brand-200">Lebih terarah.</span>
            </h1>

            <p class="text-brand-100 text-base leading-relaxed mb-8">
                Kelola presensi, tugas, nilai, dan perkembangan mahasiswa melalui dashboard yang terintegrasi.
            </p>

            {{-- Feature Card --}}
            <div class="bg-white/10 border border-white/20 rounded-xl p-5 backdrop-blur-sm">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-sm font-bold tracking-wide">📊 RINGKASAN KELAS</span>
                    <span class="text-xs text-brand-200">+ Aktif</span>
                </div>

                <div class="flex items-center gap-3 mb-3">
                    <div class="w-7 h-7 bg-green-500 rounded-full flex items-center justify-center text-xs text-white font-bold">✓</div>
                    <div>
                        <div class="text-sm font-semibold">Presensi QR</div>
                        <div class="text-xs text-brand-200">Scan untuk presensi</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 bg-brand-500 rounded-full flex items-center justify-center text-xs text-white font-bold">📝</div>
                    <div>
                        <div class="text-sm font-semibold">Nilai dan Tugas</div>
                        <div class="text-xs text-brand-200">Pantau nilai real-time</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="relative z-10 text-xs text-brand-300">
            © 2026 AcademicMonitor
        </div>
    </div>

    {{-- ==================== RIGHT PANEL (White) ==================== --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white overflow-y-auto">
        <div class="w-full max-w-md">

            {{-- Back Link --}}
            <a href="/" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-brand-700 mb-6 transition">
                ← Kembali ke Beranda
            </a>

            {{-- Portal Link --}}
            <div class="text-right mb-4">
                <a href="#" class="text-sm text-brand-600 hover:text-brand-800 font-medium transition">
                    Portal Mahasiswa →
                </a>
            </div>

            {{-- Access Badge --}}
            <div class="inline-block bg-brand-50 text-brand-700 text-[11px] font-bold tracking-wider px-3 py-1 rounded-full mb-6 border border-brand-100">
                AKSES ADMINISTRATOR & DOSEN
            </div>

            {{-- Heading --}}
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat datang 👋</h2>
            <p class="text-gray-500 text-sm mb-8">Masuk ke dashboard Anda untuk mengelola aktivitas pembelajaran.</p>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Username --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Username</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">👤</span>
                        <input
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 transition"
                            required
                            autofocus
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔒</span>
                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            class="w-full pl-10 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 transition"
                            required
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-600">
                            👁️
                        </button>
                    </div>
                </div>

                {{-- Remember & Forgot --}}
                <div class="flex justify-between items-center text-sm">
                    <label class="flex items-center gap-2 text-gray-500 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                        Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}" class="text-brand-600 hover:text-brand-800 font-medium transition">
                        Lupa password?
                    </a>
                </div>

                {{-- Submit Button --}}
                <button
                    type="submit"
                    class="w-full py-3.5 bg-gradient-to-r from-brand-700 to-brand-600 hover:from-brand-800 hover:to-brand-700 text-white font-semibold rounded-lg transition shadow-lg shadow-brand-200 text-sm"
                >
                    Masuk ke Dashboard →
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center my-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="px-4 text-xs text-gray-400">atau masuk sebagai</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            {{-- Student Login --}}
            <a href="#" class="flex items-center gap-4 border border-gray-200 rounded-xl p-4 hover:border-brand-300 hover:shadow-md transition group">
                <div class="w-10 h-10 bg-brand-50 rounded-full flex items-center justify-center text-lg">
                    👤
                </div>
                <div class="flex-1">
                    <div class="font-semibold text-sm text-gray-800">Mahasiswa</div>
                    <div class="text-xs text-gray-400">Masuk sebagai mahasiswa untuk melihat progres & presensi QR</div>
                </div>
                <span class="text-gray-300 group-hover:text-brand-500 transition text-lg">›</span>
            </a>

            {{-- Footer Links --}}
            <div class="text-center mt-8">
                <a href="#" class="text-xs text-brand-600 hover:underline">🔑 Lupa username atau password</a>
                <p class="text-[10px] text-gray-400 mt-6">
                    © 2026 AcademicMonitor — Dibuat dengan ❤ untuk Pendidikan Indonesia
                </p>
            </div>

        </div>
    </div>

    {{-- Toggle Password Script --}}
    <script>
        function togglePassword() {
            const input = document.querySelector('input[name="password"]');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>