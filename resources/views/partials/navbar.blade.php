<nav class="navbar navbar-expand-lg navbar-kursusku">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span>KursusKu</span>
            <span class="brand-badge">Edukasi</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarKursusKu" aria-controls="navbarKursusKu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarKursusKu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>

                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Kelola Kursus</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participants.*') ? 'active' : '' }}" href="{{ route('participants.index') }}">Participant</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">Enrollment</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.enrollments') }}">Laporan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}" href="{{ route('admin.activity-logs.index') }}">Audit Log</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Kelola Akun</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                    @elseif (auth()->user()->isOperator())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Kelola Kursus</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participants.*') ? 'active' : '' }}" href="{{ route('participants.index') }}">Participant</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">Enrollment</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.enrollments') }}">Laporan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('operator.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('operator.dashboard') }}">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Daftar Kursus</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}" href="{{ route('pendaftaran.create') }}">Pendaftaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">Profil</a>
                    </li>
                    @php
                        $authUser = auth()->user();
                        $roleBadge = match ($authUser->role) {
                            'admin' => ['label' => 'ADMIN', 'style' => 'background-color: #241239; color: #FBF9FF; border: 1px solid rgba(238, 231, 250, 0.5);'],
                            'operator' => ['label' => 'OPERATOR', 'style' => 'background-color: var(--color-medium-purple); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.25);'],
                            default => ['label' => 'USER', 'style' => 'background-color: var(--color-lavender); color: var(--color-deep-purple);'],
                        };
                    @endphp
                    <li class="nav-item d-flex align-items-center gap-2 ms-lg-2 mt-2 mt-lg-0">
                        <span class="small text-white-50 fw-medium text-truncate" style="max-width: 150px;" title="{{ $authUser->name }}">
                            {{ $authUser->name }}
                        </span>
                        <span class="badge rounded-pill px-2 py-1" style="font-size: 0.7rem; letter-spacing: 0.05em; {{ $roleBadge['style'] }}" data-testid="navbar-role-badge">
                            {{ $roleBadge['label'] }}
                        </span>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Daftar Kursus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#keunggulan">Keunggulan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#katalog">Katalog Kursus</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-sm btn-kursusku-primary {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}" href="{{ route('pendaftaran.create') }}">Pendaftaran</a>
                    </li>
                    <li class="nav-item d-flex align-items-center mt-2 mt-lg-0">
                        <span class="badge rounded-pill px-2 py-1" style="font-size: 0.7rem; letter-spacing: 0.05em; background-color: var(--color-lavender); color: var(--color-deep-purple); border: 1px solid var(--color-border);" data-testid="navbar-role-badge">
                            GUEST
                        </span>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="btn btn-sm btn-outline-light {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
