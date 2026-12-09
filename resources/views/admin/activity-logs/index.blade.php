@extends('layouts.app')

@section('title', 'Audit Log Aktivitas Staff - KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background-color: var(--color-deep-purple); color: #FFFFFF;">Security &amp; Traceability</span>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Audit Log Aktivitas Staff</h1>
            <p class="text-muted mb-0">Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-kursusku">&larr; Kembali ke Dashboard</a>
    </div>

    <div class="card card-kursusku mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="action" class="form-label small fw-semibold text-muted">Action</label>
                    <select name="action" id="action" class="form-select">
                        <option value="">Semua Action</option>
                        @foreach (['CREATE', 'UPDATE', 'DELETE'] as $act)
                            <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="module" class="form-label small fw-semibold text-muted">Module</label>
                    <select name="module" id="module" class="form-select">
                        <option value="">Semua Module</option>
                        @foreach (['Course', 'Participant', 'Enrollment'] as $mod)
                            <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="user_id" class="form-label small fw-semibold text-muted">User</label>
                    <select name="user_id" id="user_id" class="form-select">
                        <option value="">Semua Staff</option>
                        @foreach ($staffUsers as $staff)
                            <option value="{{ $staff->id }}" {{ (string) request('user_id') === (string) $staff->id ? 'selected' : '' }}>
                                {{ $staff->name }} ({{ ucfirst($staff->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="date" class="form-label small fw-semibold text-muted">Tanggal</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-kursusku">Reset</a>
                    <button type="submit" class="btn btn-kursusku-primary">Filter Log</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-kursusku">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Record ID</th>
                        <th>Deskripsi</th>
                        <th class="pe-4">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $badgeClass = match ($log->action) {
                                'CREATE' => 'bg-success',
                                'UPDATE' => 'bg-primary',
                                'DELETE' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 text-nowrap small text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                <div class="fw-semibold" style="color: var(--color-deep-purple);">{{ $log->user_name }}</div>
                                <div class="small text-muted text-capitalize">{{ $log->role }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }}">{{ $log->action }}</span>
                            </td>
                            <td class="fw-medium">{{ $log->module }}</td>
                            <td class="text-muted">{{ $log->record_id ?? '-' }}</td>
                            <td>{{ $log->description }}</td>
                            <td class="pe-4 small text-muted text-nowrap">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Belum ada aktivitas yang tercatat sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
