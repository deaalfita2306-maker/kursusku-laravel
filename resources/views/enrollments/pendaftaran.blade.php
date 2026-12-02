@extends('layouts.app')

@section('title', 'Pendaftaran Kursus — ' . ($siteName ?? 'KursusKu'))

@section('content')
<section class="section section-alt py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="section-header text-center mb-4">
                    <span class="section-tag">Pendaftaran Publik</span>
                    <h1 class="section-title">Pendaftaran Kursus</h1>
                    <p class="section-desc">
                        Lengkapi identitas Anda, unggah foto participant, dan pilih program kursus yang tersedia.
                    </p>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5 bg-white">
                        @if ($errors->any())
                            <div class="alert alert-danger small" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="course_id" class="form-label fw-bold text-secondary">
                                    Pilihan Kursus <span class="text-danger">*</span>
                                </label>
                                <select
                                    class="form-select @error('course_id') is-invalid @enderror"
                                    id="course_id"
                                    name="course_id"
                                    required
                                >
                                    <option value="">-- Pilih Program Kursus --</option>
                                    @foreach ($courses as $c)
                                        <option value="{{ data_get($c, 'id') }}" {{ old('course_id') == data_get($c, 'id') ? 'selected' : '' }}>
                                            {{ data_get($c, 'code') }} — {{ data_get($c, 'name') }} (Sisa {{ data_get($c, 'available_quota') }} kursi)
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted small d-block">
                                    Status Ketersediaan Kursi:
                                </label>
                                <div id="availability" class="rounded-3">
                                    <div class="alert alert-info py-2 px-3 mb-0 small">
                                        Silakan pilih kursus untuk melihat sisa ketersediaan kursi.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold text-secondary">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap Anda"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold text-secondary">
                                    Alamat Email <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-bold text-secondary">
                                    Nomor HP <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="0812xxxxxxxx"
                                    required
                                >
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="photo" class="form-label fw-bold text-secondary">
                                    Foto Participant
                                </label>
                                <input
                                    type="file"
                                    class="form-control @error('photo') is-invalid @enderror"
                                    id="photo"
                                    name="photo"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Format yang diperbolehkan: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-purple btn-lg shadow-sm">
                                    Daftar Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
