@extends('layouts.app')

@section('title', 'Dashboard Operator — KursusKu')

@section('content')
<div class="container py-5">
    <div class="row align-items-lg-center g-3 mb-4">
        <div class="col-lg-5">
            <span class="badge bg-purple text-white px-3 py-2 mb-2">Panel Operator</span>
            <h1 class="h3 fw-bold mb-1">Dashboard Operator KursusKu</h1>
            <p class="text-muted mb-0">Kelola data operasional kursus, participant, dan enrollment.</p>
        </div>
        <div class="col-lg-7">
            <div class="bg-white border-0 shadow-sm rounded-4 p-3">
                <div class="row row-cols-1 row-cols-sm-3 g-2">
                    <div class="col">
                        <a href="{{ route('courses.create') }}" class="btn btn-purple w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 px-3 fw-medium">
                            <i class="bi bi-plus-circle"></i><span>Tambah Kursus</span>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('participants.create') }}" class="btn btn-outline-purple w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 px-3 fw-medium">
                            <i class="bi bi-person-plus"></i><span>Tambah Participant</span>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('enrollments.create') }}" class="btn btn-outline-purple w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 px-3 fw-medium">
                            <i class="bi bi-journal-plus"></i><span>Tambah Enrollment</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-semibold mb-1">TOTAL KURSUS</div>
                    <div class="display-6 fw-bold text-purple">{{ $totalCourses }}</div>
                    <div class="small text-muted mt-1">{{ $openCourses }} Kursus berstatus Open</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-semibold mb-1">TOTAL PARTICIPANT</div>
                    <div class="display-6 fw-bold text-dark">{{ $totalParticipants }}</div>
                    <div class="small text-muted mt-1">Peserta terdaftar di database</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-semibold mb-1">TOTAL ENROLLMENT</div>
                    <div class="display-6 fw-bold text-dark">{{ $totalEnrollments }}</div>
                    <div class="small text-muted mt-1">Pendaftaran kursus aktif</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Kursus Terbaru</h2>
                    <a href="{{ route('courses.index') }}" class="small text-decoration-none text-purple fw-semibold">Kelola Kursus &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-2">Kode</th>
                                    <th class="px-4 py-2">Nama</th>
                                    <th class="px-4 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentCourses as $c)
                                    <tr>
                                        <td class="px-4 py-2 font-monospace">{{ $c->code }}</td>
                                        <td class="px-4 py-2 fw-semibold">{{ $c->name }}</td>
                                        <td class="px-4 py-2">
                                            <span class="badge {{ $c->status === 'open' ? 'bg-success' : ($c->status === 'closed' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                {{ ucfirst($c->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada data kursus.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Aktivitas Enrollment Terbaru</h2>
                    <a href="{{ route('enrollments.index') }}" class="small text-decoration-none text-purple fw-semibold">Lihat Semua &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-2">Peserta</th>
                                    <th class="px-4 py-2">Kursus</th>
                                    <th class="px-4 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentEnrollments as $e)
                                    <tr>
                                        <td class="px-4 py-2">
                                            <div class="fw-semibold">{{ $e->participant?->name ?? '-' }}</div>
                                            <div class="small text-muted">{{ $e->participant?->email ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-2">{{ $e->course?->name ?? '-' }}</td>
                                        <td class="px-4 py-2">
                                            <span class="badge bg-primary-subtle text-primary">{{ ucfirst($e->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada enrollment.</td></tr>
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
