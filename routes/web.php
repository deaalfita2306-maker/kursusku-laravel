<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\ReportController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - KursusKu
|--------------------------------------------------------------------------
*/

// Halaman Beranda (Publik)
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Pendaftaran Publik (Guest / Tanpa Login)
Route::get('/pendaftaran', [PublicRegistrationController::class, 'create'])
    ->name('pendaftaran.create');
Route::post('/pendaftaran', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('pendaftaran.store');

// Rute Khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs.index');

    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');
});

// Rute Operasional Staff (Admin & Operator) — Ditempatkan sebelum courses/{course}
Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::patch('/courses/{course}', [CourseController::class, 'update']);

    Route::resource('participants', ParticipantController::class)->except(['destroy']);
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/reports/enrollments', [ReportController::class, 'enrollments'])->name('reports.enrollments');
    Route::get('/reports/enrollments/csv', [ReportController::class, 'exportEnrollmentsCsv'])->name('reports.enrollments.csv');
    Route::get('/reports/enrollments/pdf', [ReportController::class, 'exportEnrollmentsPdf'])->name('reports.enrollments.pdf');

    Route::get('/reports/courses', [ReportController::class, 'courses'])->name('reports.courses');
    Route::get('/reports/courses/csv', [ReportController::class, 'exportCoursesCsv'])->name('reports.courses.csv');
    Route::get('/reports/courses/pdf', [ReportController::class, 'exportCoursesPdf'])->name('reports.courses.pdf');

    Route::get('/reports/participants', [ReportController::class, 'participants'])->name('reports.participants');
    Route::get('/reports/participants/csv', [ReportController::class, 'exportParticipantsCsv'])->name('reports.participants.csv');
    Route::get('/reports/participants/pdf', [ReportController::class, 'exportParticipantsPdf'])->name('reports.participants.pdf');
});

// Rute Dashboard Operator
Route::middleware(['auth', 'staff'])->get('/operator/dashboard', [DashboardController::class, 'operator'])
    ->name('operator.dashboard');

// Rute Publik Course (Guest melihat open; Staff melihat semua)
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

// Endpoint JSON Ketersediaan Kursus (Ajax GET)
$availabilityHandler = function (Request $request, Course $course) {
    if (! $request->user()?->isStaff() && $course->status !== 'open') {
        abort(404);
    }

    $registered = $course->enrollments()->count();

    return response()->json([
        'id' => $course->id,
        'code' => $course->code,
        'name' => $course->name,
        'quota' => $course->quota,
        'remaining_quota' => max(0, (int) $course->quota - $registered),
        'status' => $course->status,
    ]);
};

Route::get('/availability/{course}', $availabilityHandler)->name('courses.availability');
Route::get('/courses/{course}/availability', $availabilityHandler);

// Rute Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Rute Terproteksi Autentikasi (Semua User Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});
