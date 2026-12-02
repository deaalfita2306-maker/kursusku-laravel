<?php

<<<<<<< HEAD
=======
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
>>>>>>> 2583089 (uas-pertemuan-15)
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\EnrollmentController;

<<<<<<< HEAD
/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect('/login'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/forgot-password', fn () => view('auth.forgot-password'))->name('password.request');
Route::post('/forgot-password', fn () => back()->with('status', 'Link reset password telah dikirim ke email Anda.'))->name('password.email');

/*
|--------------------------------------------------------------------------
| Halaman Administrator (cek login di controller)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard',   [DashboardController::class,   'index'])->name('dashboard');
Route::get('/course',      [CourseController::class,      'index'])->name('course.index');
Route::get('/participant', [ParticipantController::class, 'index'])->name('participant.index');
Route::get('/enrollment',  [EnrollmentController::class,  'index'])->name('enrollment.index');
=======
// ==================== HALAMAN PUBLIK (GUEST, USER, STAFF) ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/informasi', [HomeController::class, 'info'])->name('info');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}/availability', [CourseController::class, 'availability'])
    ->name('courses.availability');

// Public Registration Visitor ke Course (dapat diakses tanpa login)
Route::get('/pendaftaran', [EnrollmentController::class, 'pendaftaran'])->name('pendaftaran');
Route::post('/pendaftaran', [EnrollmentController::class, 'registerPublic'])->name('pendaftaran.store');
Route::post('/pendaftaran/preview', [EnrollmentController::class, 'preview'])->name('enrollments.preview');

// ==================== AUTENTIKASI (GUEST ONLY) ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// ==================== ROUTE TERAUTENTIKASI (USER, OPERATOR, ADMIN) ====================
Route::middleware(['auth', 'role:user,operator,admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (otomatis mengarahkan admin/operator ke dashboard masing-masing)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Pengguna (hanya akun sendiri)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Enrollment
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enrollSelf'])
        ->whereNumber('course')
        ->name('courses.enroll');
});

// ==================== ROUTE STAFF (ADMIN & OPERATOR) ====================
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    // Tambah & Edit Kursus
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->whereNumber('course')->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->whereNumber('course')->name('courses.update');

    // Kelola Participant (Lihat, Tambah, Edit)
    Route::get('/participants', [ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/participants/create', [ParticipantController::class, 'create'])->name('participants.create');
    Route::post('/participants', [ParticipantController::class, 'store'])->name('participants.store');
    Route::get('/participants/{participant}/edit', [ParticipantController::class, 'edit'])->whereNumber('participant')->name('participants.edit');
    Route::put('/participants/{participant}', [ParticipantController::class, 'update'])->whereNumber('participant')->name('participants.update');

    // Tambah Enrollment oleh Staff
    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
});

// ==================== ROUTE KHUSUS OPERATOR ====================
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::get('/operator/dashboard', [DashboardController::class, 'operator'])->name('operator.dashboard');
});

// ==================== ROUTE KHUSUS ADMIN ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    // Hapus Course & Participant (Admin Only)
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->whereNumber('course')->name('courses.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->whereNumber('participant')->name('participants.destroy');

    // Manajemen Akun Admin & Operator (Admin Only)
    Route::resource('admin/users', AdminUserController::class)
        ->names('admin.users')
        ->except(['show']);
});

// Detail Kursus Publik (diletakkan setelah /courses/create agar tidak bentrok)
Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->whereNumber('course')
    ->name('courses.show');
>>>>>>> 2583089 (uas-pertemuan-15)
