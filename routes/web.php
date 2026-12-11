<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\LessonTopicController;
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
    Route::prefix('student')->name('student.')->middleware('role:student')->group(function (): void {
        Route::get('/dashboard', [LearningController::class, 'dashboard'])->name('dashboard');
        Route::get('/lessons', [LearningController::class, 'index'])->name('lessons.index');
        Route::get('/lessons/{lesson}', [LearningController::class, 'show'])->name('lessons.show');
        Route::get('/lessons/{lesson}/topics/{topic}', [LearningController::class, 'topic'])->name('lessons.topic');
        Route::get('/lessons/{lesson}/example', [LearningController::class, 'download'])->name('lessons.download');
        Route::post('/lessons/{lesson}/progress', [LearningController::class, 'progress'])->name('lessons.progress');
        Route::get('/textbook', [LearningController::class, 'textbook'])->name('textbook');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('students', StudentManagementController::class)->except('show');
        Route::resource('topics', LessonTopicController::class)->except('show');
        Route::get('/students/{student}/password', [StudentManagementController::class, 'passwordForm'])->name('students.password.edit');
        Route::patch('/students/{student}/password', [StudentManagementController::class, 'resetPassword'])->name('students.password.update');
        Route::patch('/students/{student}/status', [StudentManagementController::class, 'status'])->name('students.status');
    });
});
