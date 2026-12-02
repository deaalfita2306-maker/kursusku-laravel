<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\EnrollmentController;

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