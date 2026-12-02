<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KurusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:'#fdf2f8',100:'#fce7f3',200:'#fbcfe8',
                            300:'#f9a8d4',400:'#f472b6',500:'#ec4899',
                            600:'#db2777',700:'#be185d',800:'#9d174d',900:'#831843',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-50 min-h-screen font-sans">

    @include('layouts.navigation')

    <div class="max-w-7xl mx-auto px-6 py-10">

        {{-- Page Header --}}
        <div class="mb-8">
            <div class="text-xs font-bold tracking-[3px] text-brand-600 uppercase mb-2">Dashboard</div>
            <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, Administrator KurusKu 👋</h1>
            <p class="text-gray-500 text-sm mt-1">Ringkasan aktivitas pembelajaran Anda hari ini.</p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <div class="bg-white border border-brand-100 rounded-xl p-6 hover:shadow-lg hover:shadow-brand-100/50 transition">
                <div class="w-11 h-11 bg-brand-50 rounded-xl flex items-center justify-center text-xl mb-4">📖</div>
                <div class="text-3xl font-bold text-gray-900">24</div>
                <div class="text-sm text-gray-500 mt-1">Total Course</div>
            </div>

            <div class="bg-white border border-brand-100 rounded-xl p-6 hover:shadow-lg hover:shadow-brand-100/50 transition">
                <div class="w-11 h-11 bg-brand-50 rounded-xl flex items-center justify-center text-xl mb-4">👥</div>
                <div class="text-3xl font-bold text-gray-900">156</div>
                <div class="text-sm text-gray-500 mt-1">Total Participant</div>
            </div>

            <div class="bg-white border border-brand-100 rounded-xl p-6 hover:shadow-lg hover:shadow-brand-100/50 transition">
                <div class="w-11 h-11 bg-brand-50 rounded-xl flex items-center justify-center text-xl mb-4">📋</div>
                <div class="text-3xl font-bold text-gray-900">89</div>
                <div class="text-sm text-gray-500 mt-1">Enrollment Aktif</div>
            </div>

            <div class="bg-white border border-brand-100 rounded-xl p-6 hover:shadow-lg hover:shadow-brand-100/50 transition">
                <div class="w-11 h-11 bg-brand-50 rounded-xl flex items-center justify-center text-xl mb-4">✅</div>
                <div class="text-3xl font-bold text-gray-900">98%</div>
                <div class="text-sm text-gray-500 mt-1">Tingkat Kehadiran</div>
            </div>

        </div>

        {{-- Activity Card --}}
        <div class="bg-white border border-brand-100 rounded-xl p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-5">Aktivitas Terbaru</h3>

            <div class="flex items-center gap-4 p-4 bg-brand-50 rounded-xl mb-3">
                <div class="w-10 h-10 bg-brand-600 text-white rounded-full flex items-center justify-center text-lg font-bold flex-shrink-0">+</div>
                <div>
                    <div class="text-sm font-semibold text-gray-800">Course baru "Pemrograman Web" ditambahkan</div>
                    <div class="text-xs text-gray-400 mt-0.5">2 jam yang lalu</div>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 bg-brand-50 rounded-xl">
                <div class="w-10 h-10 bg-brand-600 text-white rounded-full flex items-center justify-center text-lg flex-shrink-0">👥</div>
                <div>
                    <div class="text-sm font-semibold text-gray-800">15 mahasiswa baru enrolled ke course "Basis Data"</div>
                    <div class="text-xs text-gray-400 mt-0.5">5 jam yang lalu</div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>