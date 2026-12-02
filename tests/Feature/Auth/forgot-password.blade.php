<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - KurusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#fdf2f8', 100: '#fce7f3', 200: '#fbcfe8',
                            300: '#f9a8d4', 400: '#f472b6', 500: '#ec4899',
                            600: '#db2777', 700: '#be185d', 800: '#9d174d',
                            900: '#831843',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="flex h-screen font-sans">

    {{-- LEFT PANEL --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 text-white flex-col justify-between p-12 relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-72 h-72 bg-brand-600 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-48 h-48 bg-brand-500 rounded-full opacity-10 blur-2xl"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-brand-800 font-bold text-lg">📋</div>
                <span class="text-xl font-semibold tracking-wide">AcademicMonitor</span>
            </div>
        </div>

        <div class="relative z-10 max-w-md">
            <div class="inline-flex items-center gap-2 bg-white/15 border border-white/25 px-4 py-1.5 rounded-full text-xs font-semibold tracking-widest uppercase mb-8">
                🔐 Reset Password
            </div>
            <h1 class="text-5xl font-bold leading-tight mb-6">
                Lupa password?<br>
                <span class="text-brand-200">Tidak masalah.</span>
            </h1>
            <p class="text-brand-100 text-base leading-relaxed">
                Masukkan email Anda dan kami akan mengirimkan link untuk mereset password Anda.
            </p>
        </div>

        <div class="relative z-10 text-xs text-brand-300">© 2026 AcademicMonitor</div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md">

            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-brand-700 mb-8 transition">
                ← Kembali ke Login
            </a>

            <h2 class="text-3xl font-bold text-gray-900 mb-2">Lupa Password 🔒</h2>
            <p class="text-gray-500 text-sm mb-8">Masukkan email Anda untuk menerima link reset password.</p>

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 transition"
                        required
                        autofocus
                    >
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-brand-700 to-brand-600 hover:from-brand-800 hover:to-brand-700 text-white font-semibold rounded-lg transition shadow-lg shadow-brand-200 text-sm">
                    Kirim Link Reset →
                </button>
            </form>

            <p class="text-center text-[10px] text-gray-400 mt-10">© 2026 Academic Monitor</p>
        </div>
    </div>

</body>
</html>