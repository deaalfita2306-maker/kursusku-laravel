@extends('layouts.app')

@section('title', 'Dashboard Admin - KursusKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background-color: var(--color-deep-purple); color: #FFFFFF;">Panel Administrator</span>
            <h1 class="h3 mb-1" style="color: var(--color-deep-purple); font-weight: 700;">Dashboard Administratif</h1>
            <p class="text-muted mb-0">Kelola data kursus, akun pengguna, dan pantau operasional KursusKu.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('courses.create') }}" class="btn btn-kursusku-primary">+ Tambah Kursus</a>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-kursusku">Kelola Participant</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-kursusku">Kelola Akun</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-kursusku">Profil Admin</a>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white" style="border: 1px solid var(--color-border);">
                <div class="h3 fw-bold mb-1" style="color: var(--color-deep-purple);">{{ $stats['totalCourses'] }}</div>
                <div class="small text-muted fw-semibold">Total Course</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white" style="border: 1px solid var(--color-border);">
                <div class="h3 fw-bold mb-1" style="color: #1E5E2A;">{{ $stats['openCourses'] }}</div>
                <div class="small text-muted fw-semibold">Open ({{ $stats['closedCourses'] }} Closed, {{ $stats['draftCourses'] }} Draft)</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white" style="border: 1px solid var(--color-border);">
                <div class="h3 fw-bold mb-1" style="color: var(--color-primary-purple);">{{ $stats['totalUsers'] }}</div>
                <div class="small text-muted fw-semibold">Akun Pengguna</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white" style="border: 1px solid var(--color-border);">
                <div class="h3 fw-bold mb-1" style="color: var(--color-medium-purple);">{{ $stats['totalEnrollments'] }}</div>
                <div class="small text-muted fw-semibold">Total Enrollment ({{ $stats['totalParticipants'] }} Peserta)</div>
            </div>
        </div>
    </div>

    <div class="card card-kursusku mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <div class="small text-uppercase text-muted fw-semibold" style="letter-spacing: 0.05em;">Advanced Analytics</div>
                <span class="fw-bold" style="color: var(--color-deep-purple);">Ringkasan Analitik</span>
            </div>
            <a href="{{ route('reports.enrollments') }}" class="btn btn-sm btn-outline-kursusku">Buka Laporan &amp; Export</a>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="small text-muted">Enrollment Bulan Ini</div>
                        <div class="h4 fw-bold mb-0 mt-1" style="color: var(--color-deep-purple);">{{ $analytics['enrollmentsThisMonth'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="small text-muted">Course Paling Diminati</div>
                        <div class="h6 fw-bold mb-0 mt-1 text-truncate" style="color: var(--color-deep-purple);" title="{{ $analytics['mostPopularCourse'] }}">{{ $analytics['mostPopularCourse'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="small text-muted">Rata-rata Enrollment / Course</div>
                        <div class="h4 fw-bold mb-0 mt-1" style="color: var(--color-deep-purple);">{{ number_format($analytics['avgEnrollmentPerCourse'], 1, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="small text-muted">Pemakaian Total Kuota</div>
                        <div class="h4 fw-bold mb-0 mt-1" style="color: var(--color-deep-purple);">{{ number_format($analytics['quotaUtilization'], 1, ',', '.') }}%</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="p-3 rounded-3 border bg-white h-100">
                        <h2 class="h6 fw-bold mb-1" style="color: var(--color-deep-purple);">Enrollment per Course</h2>
                        <p class="small text-muted mb-3">Membandingkan jumlah enrollment pada masing-masing course.</p>
                        <canvas id="courseEnrollmentChart" height="220"></canvas>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="p-3 rounded-3 border bg-white h-100">
                        <h2 class="h6 fw-bold mb-1" style="color: var(--color-deep-purple);">Trend Enrollment 6 Bulan</h2>
                        <p class="small text-muted mb-3">Perkembangan jumlah pendaftaran berdasarkan waktu.</p>
                        <canvas id="enrollmentTrendChart" height="220"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const courseCtx = document.getElementById('courseEnrollmentChart');
            if (courseCtx) {
                new Chart(courseCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($courseChartLabels),
                        datasets: [{
                            label: 'Jumlah Enrollment',
                            data: @json($courseChartValues),
                            backgroundColor: '#2563EB',
                            borderRadius: 4,
                            barThickness: 16
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }

            const trendCtx = document.getElementById('enrollmentTrendChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @json($trendLabels),
                        datasets: [{
                            label: 'Total Enrollment',
                            data: @json($trendValues),
                            borderColor: '#1E7E48',
                            backgroundColor: 'rgba(30, 126, 72, 0.12)',
                            tension: 0.3,
                            fill: true,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }
        });
    </script>

    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card card-kursusku h-100">
                <div class="card-header">
                    <span class="fw-semibold" style="color: var(--color-deep-purple);">Informasi Administrator</span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Nama</dt>
                        <dd class="col-sm-8 fw-semibold" style="color: var(--color-deep-purple);">{{ $user->name }}</dd>
                        <dt class="col-sm-4 text-muted">Email</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>
                        <dt class="col-sm-4 text-muted">Role</dt>
                        <dd class="col-sm-8 text-uppercase fw-semibold">{{ $user->role }}</dd>
                    </dl>
                </div>
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-kursusku">Ubah Profil Sendiri &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card card-kursusku h-100">
                <div class="card-header">
                    <span class="fw-semibold" style="color: var(--color-deep-purple);">Menu Pengelolaan Cepat</span>
                </div>
                <div class="card-body d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                        <div>
                            <div class="fw-semibold" style="color: var(--color-deep-purple);">Pengelolaan Course</div>
                            <small class="text-muted">Tambah, ubah, atur status, atau hapus program kursus.</small>
                        </div>
                        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-kursusku-primary">Kelola Course</a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                        <div>
                            <div class="fw-semibold" style="color: var(--color-deep-purple);">Pengelolaan Akun User</div>
                            <small class="text-muted">Lihat daftar akun Admin dan User terdaftar.</small>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-kursusku">Daftar User</a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold" style="color: var(--color-deep-purple);">Data Enrollment</div>
                            <small class="text-muted">Pantau seluruh pendaftaran peserta pada program kursus.</small>
                        </div>
                        <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-kursusku">Lihat Enrollment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
