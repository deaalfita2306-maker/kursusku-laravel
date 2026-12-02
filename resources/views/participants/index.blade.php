@extends('layouts.app')

@section('title', 'Daftar Participant — KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <span class="badge bg-purple-subtle text-purple px-3 py-2 mb-2">Data Peserta</span>
            <h1 class="h3 fw-bold mb-1">Daftar Participant</h1>
            <p class="text-muted small mb-0">Kelola data peserta pelatihan yang terdaftar di KursusKu.</p>
        </div>
        @if (auth()->user()->isStaff())
            <a href="{{ route('participants.create') }}" class="btn btn-purple">
                <i class="bi bi-person-plus me-1"></i>Tambah Participant
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-4">
        <div class="col-md-8">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama, email, atau nomor HP...">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-purple">Cari</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-3" style="width: 60px">No</th>
                        <th class="px-3 py-3">Foto</th>
                        <th class="px-3 py-3">Nama</th>
                        <th class="px-3 py-3">Email</th>
                        <th class="px-3 py-3">Nomor HP</th>
                        <th class="px-3 py-3 text-center">Enrollment</th>
                        <th class="px-3 py-3 text-end" style="min-width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participants as $participant)
                        <tr>
                            <td class="px-3 py-3">{{ $participants->firstItem() + $loop->index }}</td>
                            <td class="px-3 py-3">
                                @if ($participant->photo)
                                    <img src="{{ asset('storage/' . $participant->photo) }}" alt="Foto {{ $participant->name }}" class="rounded-circle object-fit-cover border" style="width: 40px; height: 40px;">
                                @else
                                    <div class="rounded-circle bg-purple-subtle text-purple d-inline-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-3 fw-semibold">{{ $participant->name }}</td>
                            <td class="px-3 py-3 text-secondary">{{ $participant->email }}</td>
                            <td class="px-3 py-3 text-secondary">{{ $participant->phone ?? '-' }}</td>
                            <td class="px-3 py-3 text-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary">
                                    {{ $participant->enrollments_count }} Kursus
                                </span>
                            </td>
                            <td class="px-3 py-3 text-end text-nowrap">
                                <div class="d-none d-md-inline-flex align-items-center justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-pencil-square"></i><span>Edit</span>
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <form action="{{ route('participants.destroy', $participant) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Yakin ingin menghapus participant {{ $participant->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-trash"></i><span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <div class="dropdown d-inline-block d-md-none">
                                    <button class="btn btn-sm btn-outline-purple dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Aksi
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('participants.edit', $participant) }}">
                                                <i class="bi bi-pencil-square text-warning"></i> Edit
                                            </a>
                                        </li>
                                        @if (auth()->user()->isAdmin())
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('participants.destroy', $participant) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus participant {{ $participant->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Belum ada data participant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $participants->links() }}
    </div>
</div>
@endsection
