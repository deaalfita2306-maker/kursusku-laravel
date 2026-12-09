@extends('layouts.app')

@section('title', 'Kelola Participant - KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Daftar Participant</h1>
            <p class="text-muted mb-0">Kelola data peserta, informasi kontak, foto, dan riwayat enrollment.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.participants.csv', ['search' => request('q')]) }}" class="btn btn-outline-success">Export CSV</a>
            <a href="{{ route('reports.participants.pdf', ['search' => request('q')]) }}" class="btn btn-outline-danger">Export PDF</a>
            <a href="{{ route('participants.create') }}" class="btn btn-kursusku-primary">+ Tambah Participant</a>
        </div>
    </div>

    <div class="card card-kursusku mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('participants.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-8">
                    <label for="q" class="form-label small fw-semibold mb-1" style="color: var(--color-deep-purple);">Cari Participant</label>
                    <input type="text" id="q" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Cari berdasarkan nama, email, atau nomor HP...">
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-kursusku-primary flex-grow-1">Cari</button>
                    <a href="{{ route('participants.index') }}" class="btn btn-outline-kursusku">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-kursusku">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: var(--color-lavender); color: var(--color-deep-purple);">
                        <tr>
                            <th class="py-3 px-3 text-center" style="width: 60px;">No</th>
                            <th class="py-3 px-3" style="width: 70px;">Foto</th>
                            <th class="py-3 px-3">Nama &amp; Email</th>
                            <th class="py-3 px-3">Nomor HP</th>
                            <th class="py-3 px-3 text-center">Enrollment</th>
                            <th class="py-3 px-3 text-center" style="width: 210px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($participants as $participant)
                            <tr>
                                <td class="py-3 px-3 text-center text-muted fw-semibold">
                                    {{ $participants->firstItem() + $loop->index }}
                                </td>
                                <td class="py-3 px-3">
                                    @if ($participant->photoUrl())
                                        <img src="{{ $participant->photoUrl() }}" alt="{{ $participant->name }}" class="rounded-circle object-fit-cover" style="width: 44px; height: 44px; border: 1px solid var(--color-border);">
                                    @else
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; background-color: var(--color-lavender); color: var(--color-deep-purple);">
                                            {{ strtoupper(substr($participant->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold" style="color: var(--color-deep-purple);">{{ $participant->name }}</div>
                                    <div class="small text-muted">{{ $participant->email }}</div>
                                </td>
                                <td class="py-3 px-3 text-muted">{{ $participant->phone ?: '-' }}</td>
                                <td class="py-3 px-3 text-center">
                                    <span class="badge bg-secondary">{{ $participant->enrollments_count }} Kursus</span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('participants.show', $participant) }}" class="btn btn-sm btn-outline-kursusku py-1 px-2">Detail</a>
                                        <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-kursusku-primary py-1 px-2">Edit</a>
                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('participants.destroy', $participant) }}" onsubmit="return confirm('Hapus participant ini?')" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-5 text-center text-muted">Belum ada data participant yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($participants->hasPages())
            <div class="card-footer bg-white border-top py-3 px-3 d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Menampilkan {{ $participants->firstItem() }}–{{ $participants->lastItem() }} dari {{ $participants->total() }} participant
                </div>
                <div class="kursusku-pagination">
                    {{ $participants->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
