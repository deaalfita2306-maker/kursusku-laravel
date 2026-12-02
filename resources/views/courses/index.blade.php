@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<<<<<<< HEAD
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Daftar Kursus</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Tambah Kursus
        </a>
=======
<div class="container py-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Daftar Kursus</h1>
            <p class="text-muted small mb-0">Temukan program pelatihan digital yang sesuai dengan kebutuhan Anda.</p>
        </div>
        @auth
            @if (auth()->user()->isStaff())
                <a href="{{ route('courses.create') }}" class="btn btn-purple">
                    + Tambah Kursus
                </a>
            @endif
        @endauth
>>>>>>> 2583089 (uas-pertemuan-15)
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Search & Filter --}}
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="search" id="live-search" name="q" value="{{ $search }}" 
                   class="form-control" placeholder="Cari kode atau nama kursus">
        </div>
        <div class="col-md-3">
            <select id="status-filter" name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="open" @selected($status === 'open')>Open</option>
                <option value="closed" @selected($status === 'closed')>Closed</option>
<<<<<<< HEAD
                <option value="draft" @selected($status === 'draft')>Draft</option>
                <option value="active" @selected($status === 'active')>Active</option>
=======
                @auth
                    @if (auth()->user()->isStaff())
                        <option value="draft" @selected($status === 'draft')>Draft</option>
                    @endif
                @endauth
>>>>>>> 2583089 (uas-pertemuan-15)
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    {{-- Tabel Course --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px">No</th>
                    <th>Kode</th>
                    <th>Nama Kursus</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th style="width: 200px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
<<<<<<< HEAD
                        <td>{{ $courses->firstItem() + $loop->index }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge 
                                @if($course->status === 'open') bg-success
                                @elseif($course->status === 'closed') bg-danger
                                @elseif($course->status === 'draft') bg-warning
                                @else bg-secondary
                                @endif">
                                {{ ucfirst($course->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada kursus yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination & Info --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
=======
                        <th style="width: 60px" class="px-3 py-3">No</th>
                        <th class="px-3 py-3">Kode</th>
                        <th class="px-3 py-3">Nama Kursus</th>
                        <th class="px-3 py-3">Fee</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3 text-end" style="min-width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td class="px-3 py-3">{{ $courses->firstItem() + $loop->index }}</td>
                            <td class="px-3 py-3 font-monospace">{{ $course->code }}</td>
                            <td class="px-3 py-3 fw-semibold">{{ $course->name }}</td>
                            <td class="px-3 py-3">Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                            <td class="px-3 py-3">
                                <span class="badge
                                    @if($course->status === 'open') bg-success
                                    @elseif($course->status === 'closed') bg-danger
                                    @elseif($course->status === 'draft') bg-warning text-dark
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-end text-nowrap">
                                {{-- Desktop: satu baris horizontal --}}
                                <div class="d-none d-md-inline-flex align-items-center justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-purple d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-eye"></i><span>Detail</span>
                                    </a>
                                    @auth
                                        @if (auth()->user()->isStaff())
                                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-pencil-square"></i><span>Edit</span>
                                            </a>
                                        @endif
                                        @if (auth()->user()->isAdmin())
                                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Yakin ingin menghapus kursus {{ $course->code }} ({{ $course->name }})?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-trash"></i><span>Hapus</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>

                                {{-- Mobile: dropdown aksi ringkas --}}
                                <div class="dropdown d-inline-block d-md-none">
                                    <button class="btn btn-sm btn-outline-purple dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Aksi
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('courses.show', $course) }}">
                                                <i class="bi bi-eye text-purple"></i> Detail
                                            </a>
                                        </li>
                                        @auth
                                            @if (auth()->user()->isStaff())
                                                <li>
                                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('courses.edit', $course) }}">
                                                        <i class="bi bi-pencil-square text-warning"></i> Edit
                                                    </a>
                                                </li>
                                            @endif
                                            @if (auth()->user()->isAdmin())
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kursus {{ $course->code }} ({{ $course->name }})?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                            <i class="bi bi-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        @endauth
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Belum Ada Data Kursus
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">
>>>>>>> 2583089 (uas-pertemuan-15)
        <small class="text-muted">
            Menampilkan {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }} 
            dari {{ $courses->total() }} kursus
        </small>
        <div class="d-flex justify-content-center">
            {{ $courses->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection