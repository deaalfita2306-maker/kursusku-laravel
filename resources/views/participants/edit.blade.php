@extends('layouts.app')

@section('title', 'Edit Participant - KursusKu')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-9 col-lg-7">
            <div class="card card-kursusku">
                <div class="card-header">
                    <h1 class="h4 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Edit Data Participant</h1>
                    <p class="text-muted small mb-0">Perbarui informasi identitas atau foto peserta.</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('participants.update', $participant) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $participant->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $participant->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Nomor HP</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $participant->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="photo" class="form-label fw-semibold">Foto Participant <small class="text-muted fw-normal">(Opsional, JPG/JPEG/PNG/WEBP, maks 2 MB)</small></label>
                            @if ($participant->photoUrl())
                                <div class="mb-2">
                                    <img src="{{ $participant->photoUrl() }}" alt="{{ $participant->name }}" class="rounded object-fit-cover" style="width: 84px; height: 84px; border: 1px solid var(--color-border);">
                                </div>
                            @endif
                            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('photo') is-invalid @enderror">
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('participants.show', $participant) }}" class="btn btn-outline-kursusku">Batal</a>
                            <button type="submit" class="btn btn-kursusku-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
