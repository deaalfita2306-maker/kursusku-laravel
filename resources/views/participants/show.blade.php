@extends('layouts.app')

@section('title', 'Detail Participant - ' . $participant->name)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="card card-kursusku mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0" style="color: var(--color-deep-purple); font-weight: 700;">Detail Participant</h1>
                    <div class="d-flex gap-2">
                        <a href="{{ route('participants.index') }}" class="btn btn-sm btn-outline-kursusku">&larr; Kembali</a>
                        <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-kursusku-primary">Edit</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column flex-sm-row align-items-start gap-4">
                        <div>
                            @if ($participant->photoUrl())
                                <img src="{{ $participant->photoUrl() }}" alt="{{ $participant->name }}" class="rounded object-fit-cover" style="width: 110px; height: 110px; border: 1px solid var(--color-border);">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center fw-bold fs-2" style="width: 110px; height: 110px; background-color: var(--color-lavender); color: var(--color-deep-purple);">
                                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <dl class="row mb-0 flex-grow-1">
                            <dt class="col-sm-3 text-muted">Nama Lengkap</dt>
                            <dd class="col-sm-9 fw-semibold" style="color: var(--color-deep-purple);">{{ $participant->name }}</dd>

                            <dt class="col-sm-3 text-muted">Email</dt>
                            <dd class="col-sm-9">{{ $participant->email }}</dd>

                            <dt class="col-sm-3 text-muted">Nomor HP</dt>
                            <dd class="col-sm-9">{{ $participant->phone ?: '-' }}</dd>

                            <dt class="col-sm-3 text-muted">Terdaftar Sejak</dt>
                            <dd class="col-sm-9 mb-0">{{ $participant->created_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="card card-kursusku">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold" style="color: var(--color-deep-purple);">Riwayat Enrollment</span>
                    <span class="badge bg-secondary">{{ $participant->enrollments->count() }} Kursus</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3">Kode</th>
                                    <th class="px-3">Nama Kursus</th>
                                    <th class="px-3 text-center">Status</th>
                                    <th class="px-3">Tanggal Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($participant->enrollments as $enrollment)
                                    <tr>
                                        <td class="px-3"><span class="badge bg-light text-dark border">{{ $enrollment->course?->code }}</span></td>
                                        <td class="px-3 fw-semibold">{{ $enrollment->course?->name }}</td>
                                        <td class="px-3 text-center"><span class="badge bg-success">{{ ucfirst($enrollment->status) }}</span></td>
                                        <td class="px-3 text-muted small">{{ $enrollment->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-muted">Belum ada riwayat enrollment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
