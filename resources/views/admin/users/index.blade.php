@extends('layouts.app')

@section('title', 'Kelola Akun Staff - Admin KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Pengelolaan Akun Admin &amp; Operator</h1>
            <p class="text-muted mb-0">Kelola akun Administrator dan Operator yang memiliki akses operasional sistem.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-kursusku">Dashboard Admin</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-kursusku-primary">+ Tambah Akun Staff</a>
        </div>
    </div>

    <div class="card card-kursusku">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold" style="color: var(--color-deep-purple);">Daftar Akun Terdaftar</span>
            <span class="badge bg-secondary">{{ $users->count() }} Akun</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: var(--color-lavender); color: var(--color-deep-purple);">
                        <tr>
                            <th class="py-3 px-3 text-center" style="width: 60px;">No</th>
                            <th class="py-3 px-3">Nama Lengkap</th>
                            <th class="py-3 px-3">Alamat Email</th>
                            <th class="py-3 px-3 text-center" style="width: 130px;">Role</th>
                            <th class="py-3 px-3" style="width: 160px;">Tanggal Dibuat</th>
                            <th class="py-3 px-3 text-center" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $account)
                            <tr>
                                <td class="py-3 px-3 text-center text-muted fw-semibold">{{ $loop->iteration }}</td>
                                <td class="py-3 px-3 fw-semibold" style="color: var(--color-deep-purple);">
                                    {{ $account->name }}
                                    @if ($account->id === auth()->id())
                                        <span class="badge bg-light text-dark border ms-1">Anda</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">{{ $account->email }}</td>
                                <td class="py-3 px-3 text-center">
                                    @if ($account->role === 'admin')
                                        <span class="badge rounded-pill px-3 py-1" style="background-color: var(--color-deep-purple); color: #FFFFFF;">Admin</span>
                                    @elseif ($account->role === 'operator')
                                        <span class="badge rounded-pill px-3 py-1" style="background-color: var(--color-primary-purple); color: #FFFFFF;">Operator</span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-1" style="background-color: var(--color-lavender); color: var(--color-deep-purple);">User</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-muted small">{{ $account->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="py-3 px-3 text-center">
                                    @if (in_array($account->role, ['admin', 'operator'], true))
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('admin.users.edit', $account) }}" class="btn btn-sm btn-kursusku-primary py-1 px-2">Edit</a>
                                            @if ($account->id !== auth()->id())
                                                <form method="POST" action="{{ route('admin.users.destroy', $account) }}" onsubmit="return confirm('Hapus akun staff ini?')" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">Read-only</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-muted">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
