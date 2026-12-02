<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - KursusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: {
            50:'#f0fdfa',100:'#ccfbf1',600:'#0d9488',700:'#0f766e',800:'#115e59' } } } } }
    </script>
</head>
<body class="bg-gray-50">
<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-10">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-brand-700 rounded-lg flex items-center justify-center"><span class="text-white font-bold text-sm">K</span></div>
                    <span class="font-bold text-gray-900 text-lg">KursusKu</span>
                </div>
<<<<<<< HEAD
                <div class="hidden md:flex items-center gap-7">
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-brand-700 font-medium">Beranda</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand-700 font-medium">Course</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand-700 font-medium">Participant</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand-700 font-medium">Enrollment</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand-700 font-medium">Akun Staff</a>
=======

                <!-- Form Card -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form method="POST" action="{{ route('courses.update', $course) }}" novalidate>
                            @csrf
                            @method('PUT')

                            <!-- Baris 1: Kode & Nama Kursus -->
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-4">
                                    <label for="code" class="form-label fw-bold text-secondary">
                                        Kode Kursus <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('code') is-invalid @enderror" 
                                        id="code" 
                                        name="code" 
                                        value="{{ old('code', $course->code) }}" 
                                        placeholder="Misal: WEB-101"
                                        maxlength="20"
                                        required
                                    >
                                    @error('code')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">Maks. 20 karakter, harus unik.</div>
                                </div>

                                <div class="col-12 col-md-8">
                                    <label for="name" class="form-label fw-bold text-secondary">
                                        Nama Kursus <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('name') is-invalid @enderror" 
                                        id="name" 
                                        name="name" 
                                        value="{{ old('name', $course->name) }}" 
                                        placeholder="Misal: Web Dasar Modern"
                                        minlength="3"
                                        maxlength="120"
                                        required
                                    >
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">Min. 3 karakter, maks. 120 karakter.</div>
                                </div>
                            </div>

                            <!-- Baris 2: Deskripsi Kursus -->
                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold text-secondary">
                                    Deskripsi Kursus
                                </label>
                                <textarea 
                                    class="form-control @error('description') is-invalid @enderror" 
                                    id="description" 
                                    name="description" 
                                    rows="3" 
                                    maxlength="2000"
                                    placeholder="Jelaskan ringkasan materi, target capaian, atau prasyarat kursus..."
                                >{{ old('description', $course->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">Maksimal 2000 karakter.</div>
                            </div>

                            <!-- Baris 3: Biaya, Kuota, & Status -->
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-4">
                                    <label for="fee" class="form-label fw-bold text-secondary">
                                        Biaya (Rp) <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        class="form-control @error('fee') is-invalid @enderror" 
                                        id="fee" 
                                        name="fee" 
                                        value="{{ old('fee', $course->fee) }}" 
                                        min="0"
                                        step="1000"
                                        required
                                    >
                                    @error('fee')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">Minimal 0 (gratis).</div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="quota" class="form-label fw-bold text-secondary">
                                        Kuota Peserta <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        class="form-control @error('quota') is-invalid @enderror" 
                                        id="quota" 
                                        name="quota" 
                                        value="{{ old('quota', $course->quota) }}" 
                                        min="1"
                                        max="500"
                                        required
                                    >
                                    @error('quota')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">Rentang kuota 1 - 500.</div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="status" class="form-label fw-bold text-secondary">
                                        Status Kursus <span class="text-danger">*</span>
                                    </label>
                                    <select 
                                        class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required
                                    >
                                        <option value="" disabled>-- Pilih Status --</option>
                                        <option value="draft" {{ old('status', $course->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="open" {{ old('status', $course->status) === 'open' ? 'selected' : '' }}>Open (Buka Pendaftaran)</option>
                                        <option value="closed" {{ old('status', $course->status) === 'closed' ? 'selected' : '' }}>Closed (Tutup)</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Baris 4: Tanggal Mulai -->
                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label for="start_date" class="form-label fw-bold text-secondary">
                                        Tanggal Mulai <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="date" 
                                        class="form-control @error('start_date') is-invalid @enderror" 
                                        id="start_date" 
                                        name="start_date" 
                                        value="{{ old('start_date', $course->start_date ? $course->start_date->format('Y-m-d') : '') }}" 
                                        required
                                    >
                                    @error('start_date')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 pt-3 border-top">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary px-4 py-2">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-purple px-4 py-2 shadow-sm">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
>>>>>>> 2583089 (uas-pertemuan-15)
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-brand-700 rounded-full flex items-center justify-center"><span class="text-white text-xs font-bold">A</span></div>
                <span class="text-sm font-medium text-gray-700">{{ $user->nama_lengkap ?? $user->name }}</span>
            </div>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="flex items-start justify-between mb-8">
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">My Profile</p>
            <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-sm text-gray-500 mt-1.5">Perbarui identitas, kontak, email login, dan password Anda</p>
        </div>
        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 bg-white">Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-gray-200 p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-brand-100 rounded-full flex items-center justify-center"><span class="text-brand-700 font-bold text-sm">A</span></div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Identitas & Kontak</h2>
                        <p class="text-[11px] text-gray-500">Role tidak dapat diubah dari halaman profil pribadi.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap ?? $user->name) }}" required
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Email Login <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm">
                            <p class="text-[11px] text-gray-500 mt-1">Setelah disimpan, email digunakan pada login berikutnya</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Nomor HP</label>
                            <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $user->nomor_hp) }}" placeholder="Contoh: 081234567890"
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Jabatan</label>
                            <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Instansi / Unit</label>
                            <input type="text" name="instansi" value="{{ old('instansi', $user->instansi) }}"
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" placeholder="Jl. Gurun Aua, Kubang Putiah, Kec. Banuhampu, Kota Bukittinggi, Sumatera Barat 26181"
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 hover:bg-brand-800 text-white font-medium rounded-lg text-sm shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-[10px] font-bold text-brand-700 uppercase tracking-[0.15em] mb-1">Account Access</h3>
                <h2 class="text-xl font-bold text-gray-900 mb-5">Informasi Akses</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Role</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-md text-[11px] font-bold bg-gray-900 text-white">{{ ucfirst($user->role ?? 'admin') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Status</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-md text-[11px] font-bold bg-brand-600 text-white">{{ $user->status ?? 'Aktif' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Login terakhir</span>
                        <span class="text-sm text-gray-900 font-medium">{{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i') : 'Belum pernah' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-[10px] font-bold text-brand-700 uppercase tracking-[0.15em] mb-1">Security</h3>
                <h2 class="text-xl font-bold text-gray-900 mb-1.5">Ganti Password</h2>
                <p class="text-[11px] text-gray-500 mb-5 leading-relaxed">Password baru minimal 8 karakter serta mengandung huruf besar-kecil, angka, dan simbol.</p>

                <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @if($errors->has('current_password'))
                        <div class="bg-red-50 border border-red-200 text-red-600 px-3 py-2 rounded-lg text-xs">{{ $errors->first('current_password') }}</div>
                    @endif

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Password Saat Ini</label>
                        <div class="relative">
                            <input type="password" name="current_password" id="current_pass" required
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm pr-16">
                            <button type="button" onclick="togglePass('current_pass', this)" class="absolute right-2 top-1/2 -translate-y-1/2 text-brand-600 text-[11px] font-semibold px-2 py-1">Lihat</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password" id="new_pass" required
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm pr-16">
                            <button type="button" onclick="togglePass('new_pass', this)" class="absolute right-2 top-1/2 -translate-y-1/2 text-brand-600 text-[11px] font-semibold px-2 py-1">Lihat</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="confirm_pass" required
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 focus:bg-white text-sm pr-16">
                            <button type="button" onclick="togglePass('confirm_pass', this)" class="absolute right-2 top-1/2 -translate-y-1/2 text-brand-600 text-[11px] font-semibold px-2 py-1">Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="w-full px-4 py-2.5 bg-brand-700 hover:bg-brand-800 text-white font-medium rounded-lg text-sm shadow-sm mt-2">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass(fieldId, btn) {
    const input = document.getElementById(fieldId);
    if (input.type === 'password') { input.type = 'text'; btn.textContent = 'Sembunyikan'; }
    else { input.type = 'password'; btn.textContent = 'Lihat'; }
}
</script>
</body>
</html>