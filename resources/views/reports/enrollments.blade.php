@extends('layouts.app')

@section('title', 'Laporan Enrollment - KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background-color: var(--color-deep-purple); color: #FFFFFF;">Reporting</span>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Laporan Enrollment</h1>
            <p class="text-muted mb-0">Filter data lalu ekspor hasil yang sama ke CSV atau PDF.</p>
        </div>
        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-kursusku">Kembali ke Enrollment</a>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active fw-semibold" href="{{ route('reports.enrollments') }}">Enrollment</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reports.courses') }}">Course</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reports.participants') }}">Participant</a>
        </li>
    </ul>

    <div class="card card-kursusku mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.enrollments') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="course_id" class="form-label small fw-semibold text-muted">Course</label>
                    <select name="course_id" id="course_id" class="form-select">
                        <option value="">Semua Course</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" {{ (string) request('course_id') === (string) $course->id ? 'selected' : '' }}>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="status" class="form-label small fw-semibold text-muted">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="registered" {{ request('status') === 'registered' ? 'selected' : '' }}>registered</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>cancelled</option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="date_from" class="form-label small fw-semibold text-muted">Dari Tanggal</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-12 col-md-3">
                    <label for="date_to" class="form-label small fw-semibold text-muted">Sampai Tanggal</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-12 d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('reports.enrollments') }}" class="btn btn-outline-kursusku">Reset</a>
                    <button type="submit" class="btn btn-kursusku-primary">Terapkan Filter</button>
                    <button type="submit" formaction="{{ route('reports.enrollments.csv') }}" formmethod="get" class="btn btn-outline-success">Export CSV</button>
                    <button type="submit" formaction="{{ route('reports.enrollments.pdf') }}" formmethod="get" class="btn btn-outline-danger">Export PDF</button>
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
                        <th>Participant</th>
                        <th>Course</th>
                        <th>Start Date</th>
                        <th>Status</th>
                        <th class="pe-4">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $index => $item)
                        <tr>
                            <td class="ps-4 text-muted">{{ $enrollments->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold" style="color: var(--color-deep-purple);">{{ $item->participant?->name ?? '-' }}</div>
                                <div class="small text-muted">{{ $item->participant?->email ?? '-' }}</div>
                            </td>
                            <td>{{ $item->course ? "{$item->course->code} - {$item->course->name}" : '-' }}</td>
                            <td class="text-nowrap">{{ $item->course?->start_date ? $item->course->start_date->format('d/m/Y') : '-' }}</td>
                            <td><span class="badge bg-primary">{{ $item->status }}</span></td>
                            <td class="pe-4 text-nowrap small text-muted">{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada data enrollment sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($enrollments->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
