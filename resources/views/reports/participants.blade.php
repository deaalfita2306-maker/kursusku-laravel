@extends('layouts.app')

@section('title', 'Laporan Participant - KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background-color: var(--color-deep-purple); color: #FFFFFF;">Reporting</span>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Laporan Participant</h1>
            <p class="text-muted mb-0">Filter data lalu ekspor hasil yang sama ke CSV atau PDF.</p>
        </div>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-kursusku">Kembali ke Participant</a>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reports.enrollments') }}">Enrollment</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reports.courses') }}">Course</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active fw-semibold" href="{{ route('reports.participants') }}">Participant</a>
        </li>
    </ul>

    <div class="card card-kursusku mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.participants') }}" class="row g-3 align-items-end">
                <div class="col-12">
                    <label for="search" class="form-label small fw-semibold text-muted">Cari Nama / Email / Telepon</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Masukkan nama, email, atau nomor telepon..." value="{{ request('search') }}">
                </div>

                <div class="col-12 d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('reports.participants') }}" class="btn btn-outline-kursusku">Reset</a>
                    <button type="submit" class="btn btn-kursusku-primary">Terapkan Filter</button>
                    <button type="submit" formaction="{{ route('reports.participants.csv') }}" formmethod="get" class="btn btn-outline-success">Export CSV</button>
                    <button type="submit" formaction="{{ route('reports.participants.pdf') }}" formmethod="get" class="btn btn-outline-danger">Export PDF</button>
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
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Total Enrollment</th>
                        <th class="pe-4">Tanggal Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participants as $index => $participant)
                        <tr>
                            <td class="ps-4 text-muted">{{ $participants->firstItem() + $index }}</td>
                            <td class="fw-semibold" style="color: var(--color-deep-purple);">{{ $participant->name }}</td>
                            <td>{{ $participant->email }}</td>
                            <td>{{ $participant->phone ?? '-' }}</td>
                            <td>{{ $participant->enrollments_count }}</td>
                            <td class="pe-4 text-nowrap small text-muted">{{ $participant->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada data participant sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($participants->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $participants->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
