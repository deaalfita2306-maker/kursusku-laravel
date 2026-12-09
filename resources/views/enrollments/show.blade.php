@extends('layouts.app')

@section('title', 'Detail Enrollment - KursusKu')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-9 col-lg-7">
            <div class="card card-kursusku">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0" style="color: var(--color-deep-purple); font-weight: 700;">Detail Enrollment</h1>
                    <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-kursusku">&larr; Kembali</a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Nama Participant</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $enrollment->participant?->name }}</dd>

                        <dt class="col-sm-4 text-muted">Email Participant</dt>
                        <dd class="col-sm-8">{{ $enrollment->participant?->email }}</dd>

                        <dt class="col-sm-4 text-muted">Nomor HP</dt>
                        <dd class="col-sm-8">{{ $enrollment->participant?->phone ?: '-' }}</dd>

                        <dt class="col-sm-4 text-muted">Kursus</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $enrollment->course?->code }} - {{ $enrollment->course?->name }}</dd>

                        <dt class="col-sm-4 text-muted">Biaya Kursus</dt>
                        <dd class="col-sm-8">Rp {{ number_format($enrollment->course?->fee ?? 0, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-muted">Status Enrollment</dt>
                        <dd class="col-sm-8"><span class="badge bg-success">{{ ucfirst($enrollment->status) }}</span></dd>

                        <dt class="col-sm-4 text-muted">Tanggal Daftar</dt>
                        <dd class="col-sm-8 mb-0">{{ $enrollment->created_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
