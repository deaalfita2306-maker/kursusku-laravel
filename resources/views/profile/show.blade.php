<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - KurusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        magenta: {
                            50: '#faf5ff', 100: '#f3e8ff', 200: '#e9d5ff',
                            300: '#d8b4fe', 400: '#c084fc', 500: '#a855f7',
                            600: '#9333ea', 700: '#7e22ce', 800: '#6b21a8', 900: '#581c87'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-magenta-50/50 min-h-screen">

    <!-- ==================== NAVBAR ==================== -->
    <nav class="bg-white border-b border-magenta-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-16">

                <!-- Logo Kiri -->
                <div class="flex items-center space-x-10">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-magenta-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">K</span>
                        </div>
                        <span class="text-xl font-bold text-gray-900">KurusKu</span>
                    </a>

                    <!-- Menu Tengah -->
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-magenta-600 hover:bg-magenta-50 rounded-lg transition">Beranda</a>
                        <a href="{{ route('course') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-magenta-600 hover:bg-magenta-50 rounded-lg transition">Course</a>
                        <a href="{{ route('participant') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-magenta-600 hover:bg-magenta-50 rounded-lg transition">Participant</a>
                        <a href="{{ route('enrollment') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-magenta-600 hover:bg-magenta-50 rounded-lg transition">Enrollment</a>
                        <a href="{{ route('akun-staff') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-magenta-600 hover:bg-magenta-50 rounded-lg transition">Akun Staff</a>
                    </div>
                </div>

                <!-- User Dropdown Kanan -->
                <div class="flex items-center space-x-3 cursor-pointer group">
                    <div class="w-9 h-9 bg-magenta-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-sm">{{ substr($user->nama_lengkap ?? 'A', 0, 1) }}</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-800">{{ $user->nama_lengkap ?? 'Administrator KurusKu' }}</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-magenta-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </nav>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Header Profil -->
        <div class="flex items-start justify-between mb-8">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] text-magenta-600 uppercase mb-2">My Profile</p>
                <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
                <p class="text-sm text-gray-500 mt-1">Perbarui identitas, kontak, email login, dan password Anda</p>
            </div>
            <a href="{{ route('dashboard') }}" class="border border-gray-300 text-gray-600 hover:border-magenta-500 hover:text-magenta-600 hover:bg-magenta-50 px-5 py-2.5 rounded-lg text-sm font-medium transition bg-white">
                Kembali ke Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-magenta-50 border-l-4 border-magenta-500 text-magenta-700 rounded-r text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- GRID 2 KOLOM -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- KOLOM KIRI: Identitas & Kontak -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-magenta-100 p-8 shadow-sm">
                <div class="flex items-center space-x-4 mb-6 pb-4 border-b border-magenta-100">
                    <div class="w-12 h-12 bg-magenta-100 rounded-xl flex items-center justify-center">
                        <span class="text-magenta-700 font-bold text-xl">{{ substr($user->nama_lengkap ?? 'A', 0, 1) }}</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Identitas &amp; Kontak</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Role tidak dapat diubah dari halaman profil pribadi.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-magenta-600">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ $user->nama_lengkap }}" required
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Login <span class="text-magenta-600">*</span></label>
                            <input type="email" name="email" value="{{ $user->email }}" required
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                            <p class="text-xs text-gray-400 mt-1.5">Setelah disimpan, email baru digunakan pada login berikutnya.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor HP</label>
                            <input type="text" name="nomor_hp" value="{{ $user->nomor_hp }}" placeholder="Contoh: 081234567890"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
                            <input type="text" name="jabatan" value="{{ $user->jabatan }}"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Instansi / Unit</label>
                            <input type="text" name="instansi" value="{{ $user->instansi }}"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                            <input type="text" name="alamat" value="{{ $user->alamat }}"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                    </div>
                    <button type="submit" class="bg-magenta-600 hover:bg-magenta-700 text-white font-semibold py-2.5 px-6 rounded-lg transition shadow-md hover:shadow-lg text-sm mt-2">
                        💾 Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- KOLOM KANAN: 2 Card -->
            <div class="space-y-6">

                <!-- Card 1: Account Access -->
                <div class="bg-white rounded-2xl border border-magenta-100 p-6 shadow-sm">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-magenta-600 uppercase mb-1">Account Access</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi akses</h3>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between py-3 border-b border-magenta-50">
                            <span class="text-sm text-gray-600 font-medium">Role</span>
                            <span class="bg-magenta-600 text-white text-xs font-bold px-3 py-1 rounded-full">{{ ucfirst($user->role ?? 'Admin') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-magenta-50">
                            <span class="text-sm text-gray-600 font-medium">Status</span>
                            <span class="bg-magenta-500 text-white text-xs font-bold px-3 py-1 rounded-full">{{ $user->status ?? 'Aktif' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <span class="text-sm text-gray-600 font-medium">Login terakhir</span>
                            <span class="text-sm font-semibold text-gray-800">
                                {{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i') : 'Belum pernah' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Security -->
                <div class="bg-white rounded-2xl border border-magenta-100 p-6 shadow-sm">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-magenta-600 uppercase mb-1">Security</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Ganti Password</h3>
                    <p class="text-xs text-gray-400 mb-4 leading-relaxed">Password baru minimal 8 karakter serta mengandung huruf besar-kecil, angka, dan simbol.</p>
                    <form method="POST" action="{{ route('profile.password') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password Saat Ini</label>
                            <input type="password" name="current_password" required
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password Baru</label>
                            <input type="password" name="new_password" minlength="8" required
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" minlength="8" required
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-magenta-50/30 focus:ring-2 focus:ring-magenta-500 focus:border-magenta-500 focus:bg-white transition text-sm">
                        </div>
                        <button type="submit" class="w-full bg-magenta-600 hover:bg-magenta-700 text-white font-semibold py-2.5 rounded-lg transition shadow-md text-sm mt-2">
                            🔐 Ubah Password
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>

</body>
</html>