<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentManagementController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');
Route::get('/admin/login', fn () => to_route('login'));

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.form')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('/student/dashboard', 'dashboard.student')->middleware('role:student')->name('student.dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('students', StudentManagementController::class)->except('show');
        Route::get('/students/{student}/password', [StudentManagementController::class, 'passwordForm'])->name('students.password.edit');
        Route::patch('/students/{student}/password', [StudentManagementController::class, 'resetPassword'])->name('students.password.update');
        Route::patch('/students/{student}/status', [StudentManagementController::class, 'status'])->name('students.status');
    });
});
