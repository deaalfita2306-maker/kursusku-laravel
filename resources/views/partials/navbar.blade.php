<!-- Header & Navigasi Reusable (Pertemuan 9, 10, 11 & 12 - Bootstrap Navbar) -->
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-kursusku">
        <div class="container">
            <a class="navbar-brand brand-link" href="{{ route('home') }}">
                <span class="brand-badge">K</span>
                <span class="brand-text">{{ $siteName ?? 'KursusKu' }}</span>
            </a>

            <!-- Tombol Hamburger Responsif Bootstrap -->
            <button 
                class="navbar-toggler" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#kursuskuNavbar" 
                aria-controls="kursuskuNavbar" 
                aria-expanded="false" 
                aria-label="Toggle navigasi"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navigasi Collapse -->
            <div class="collapse navbar-collapse" id="kursuskuNavbar">
<<<<<<< HEAD
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
=======
                @guest
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('home') }}">
                                Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('courses.index') }}">
                                Kursus
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftaran*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('pendaftaran') }}">
                                Pendaftaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('info') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('info') }}">
                                Informasi
                            </a>
                        </li>
                    </ul>
                    <div class="d-flex flex-column flex-lg-row gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-purple btn-sm px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-purple btn-sm px-3">Registrasi</a>
                    </div>
                @endguest

                @auth
                    @if (auth()->user()->isAdmin())
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('home') }}">
                                    Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('admin.dashboard') }}">
                                    Dashboard Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('courses.index') }}">
                                    Kursus
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('participants.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('participants.index') }}">
                                    Participant
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('enrollments.index') }}">
                                    Enrollment
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('admin.users.index') }}">
                                    Manajemen Pengguna
                                </a>
                            </li>
                        </ul>
                    @elseif (auth()->user()->isOperator())
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('home') }}">
                                    Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('operator.dashboard') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('operator.dashboard') }}">
                                    Dashboard Operator
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('courses.index') }}">
                                    Kursus
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('participants.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('participants.index') }}">
                                    Participant
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('enrollments.index') }}">
                                    Enrollment
                                </a>
                            </li>
                        </ul>
                    @else
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('home') }}">
                                    Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('courses.index') }}">
                                    Kursus
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold text-purple' : '' }}" href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                        </ul>
                    @endif

                    <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                        <a href="{{ route('profile.show') }}" class="btn btn-light border btn-sm d-inline-flex align-items-center gap-2 {{ request()->routeIs('profile.*') ? 'border-primary text-purple fw-semibold' : '' }}">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ auth()->user()->name }}</span>
                            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-purple' : (auth()->user()->isOperator() ? 'bg-primary' : 'bg-secondary') }} text-uppercase" style="font-size: 0.65rem;">
                                {{ auth()->user()->role }}
                            </span>
>>>>>>> 2583089 (uas-pertemuan-15)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                            Data Kursus
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.index') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">
                            Data Enrollment
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.create') ? 'active' : '' }}" href="{{ route('enrollments.create') }}">
                            Pendaftaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#katalog">
                            Katalog Kursus
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#keunggulan">
                            Keunggulan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#fasilitas">
                            Fasilitas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#kontak">
                            Kontak
                        </a>
                    </li>
                </ul>

                <div class="nav-action-wrapper mt-3 mt-lg-0">
                    <a href="{{ route('enrollments.create') }}" class="btn btn-primary btn-sm w-100">
                        Daftar Kursus
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
