@extends('layouts.app')

@section('title', 'Laporan Course - KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background-color: var(--color-deep-purple); color: #FFFFFF;">Reporting</span>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Laporan Course</h1>
            <p class="text-muted mb-0">Filter data lalu ekspor hasil yang sama ke CSV atau PDF.</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-outline-kursusku">Kembali ke Course</a>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reports.enrollments') }}">Enrollment</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active fw-semibold" href="{{ route('reports.courses') }}">Course</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reports.participants') }}">Participant</a>
        </li>
    </ul>

    <div class="card card-kursusku mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.courses') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="status" class="form-label small fw-semibold text-muted">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach (['open', 'closed', 'draft'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-8">
                    <label for="search" class="form-label small fw-semibold text-muted">Cari Kode / Nama Course</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Masukkan kode atau nama course..." value="{{ request('search') }}">
                </div>

                <div class="col-12 d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('reports.courses') }}" class="btn btn-outline-kursusku">Reset</a>
                    <button type="submit" class="btn btn-kursusku-primary">Terapkan Filter</button>
                    <button type="submit" formaction="{{ route('reports.courses.csv') }}" formmethod="get" class="btn btn-outline-success">Export CSV</button>
                    <button type="submit" formaction="{{ route('reports.courses.pdf') }}" formmethod="get" class="btn btn-outline-danger">Export PDF</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-kursusku">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Kode</th>
                        <th>Nama Course</th>
                        <th>Status</th>
                        <th>Kuota</th>
                        <th>Terdaftar</th>
                        <th>Sisa Kuota</th>
                        <th class="pe-4">Tanggal Mulai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $index => $course)
                        @php
                            $enrolled = (int) $course->enrollments_count;
                            $remaining = max(0, (int) $course->quota - $enrolled);
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted">{{ $courses->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $course->code }}</td>
                            <td>{{ $course->name }}</td>
                            <td><span class="badge bg-secondary text-uppercase">{{ $course->status }}</span></td>
                            <td>{{ $course->quota }}</td>
                            <td>{{ $enrolled }}</td>
                            <td>{{ $remaining }}</td>
                            <td class="pe-4 text-nowrap">{{ $course->start_date ? $course->start_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Tidak ada data course sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($courses->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
