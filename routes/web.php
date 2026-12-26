<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\LessonTopicController;
use App\Http\Controllers\StudentManagementController;
use App\Http\Controllers\StudentNotificationController;
use App\Http\Controllers\StudentAccountController;
use App\Http\Controllers\StudyResourceController;
use App\Http\Controllers\ManagementController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');
Route::get('/subjects', [StudyResourceController::class, 'index'])->name('subjects.index');
Route::get('/admin/login', fn () => to_route('login'));

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.form')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::prefix('student')->name('student.')->middleware('role:student')->group(function (): void {
        Route::get('/resources/{resource}/download', [StudyResourceController::class, 'download'])->name('resources.download');
        Route::get('/resources/{resource}/preview', [StudyResourceController::class, 'preview'])->name('resources.preview');
        Route::get('/account', [StudentAccountController::class, 'edit'])->name('account.edit');
        Route::patch('/account', [StudentAccountController::class, 'update'])->name('account.update');
        Route::patch('/account/password', [StudentAccountController::class, 'updatePassword'])->name('account.password');
        Route::get('/notifications', [StudentNotificationController::class, 'studentIndex'])->name('notifications.index');
        Route::post('/notifications/read-all', [StudentNotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifications/{notification}/read', [StudentNotificationController::class, 'markRead'])->name('notifications.read');
        Route::get('/payments/{payment}/receipt', [StudentNotificationController::class, 'studentReceipt'])->name('payments.receipt');
        Route::get('/dashboard', [LearningController::class, 'dashboard'])->name('dashboard');
        Route::get('/exams', ExamController::class)->name('exams');
        Route::post('/exams/start', [ExamController::class, 'start'])->middleware('throttle:30,1')->name('exams.start');
        Route::post('/exams/submit', [ExamController::class, 'submit'])->name('exams.submit');
        Route::get('/lessons', [LearningController::class, 'index'])->name('lessons.index');
        Route::get('/lessons/{lesson}', [LearningController::class, 'show'])->name('lessons.show');
        Route::get('/lessons/{lesson}/topics/{topic}', [LearningController::class, 'topic'])->name('lessons.topic');
        Route::get('/lessons/{lesson}/example', [LearningController::class, 'download'])->name('lessons.download');
        Route::post('/lessons/{lesson}/progress', [LearningController::class, 'progress'])->name('lessons.progress');
        Route::get('/textbook', [LearningController::class, 'textbook'])->name('textbook');
        Route::get('/textbook/examples/{image}', [LearningController::class, 'textbookExample'])
            ->where('image', '[a-z0-9-]+')->name('textbook.example');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
        Route::get('/resources', [StudyResourceController::class, 'adminIndex'])->name('resources.index');
        Route::post('/resources', [StudyResourceController::class, 'store'])->name('resources.store');
        Route::patch('/resources/{resource}', [StudyResourceController::class, 'update'])->name('resources.update');
        Route::delete('/resources/{resource}', [StudyResourceController::class, 'destroy'])->name('resources.destroy');
        Route::get('/notifications', [StudentNotificationController::class, 'adminIndex'])->name('notifications.index');
        Route::post('/notifications', [StudentNotificationController::class, 'send'])->name('notifications.send');
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('students', StudentManagementController::class)->except('show');
        Route::get('/students/{student}/payments', [StudentManagementController::class, 'payments'])->name('students.payments');
        Route::post('/students/{student}/payments', [StudentManagementController::class, 'storePayment'])->name('students.payments.store');
        Route::get('/students/{student}/payments/{payment}/receipt', [StudentManagementController::class, 'receipt'])->name('students.payments.receipt');
        Route::delete('/students/{student}/payments/{payment}', [StudentManagementController::class, 'destroyPayment'])->name('students.payments.destroy');
        Route::prefix('manage/questions')->name('questions.')->controller(\App\Http\Controllers\QuestionBankController::class)->group(function () {
            Route::get('template', 'template')->name('template');
            Route::get('export', 'export')->name('export');
            Route::post('import', 'import')->name('import');
            Route::delete('all', 'clear')->name('clear');
            Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
        });
        Route::get('/manage/{section}', [ManagementController::class, 'index'])->name('manage');
        Route::post('/manage/{section}/{id?}', [ManagementController::class, 'save'])->name('manage.save');
        Route::get('/results', [ManagementController::class, 'results'])->name('results');
        Route::get('/settings', [ManagementController::class, 'settings'])->name('settings');
        Route::put('/settings', [ManagementController::class, 'updateSettings'])->name('settings.update');
        Route::resource('topics', LessonTopicController::class)->except('show');
        Route::get('/students/{student}/password', [StudentManagementController::class, 'passwordForm'])->name('students.password.edit');
        Route::patch('/students/{student}/password', [StudentManagementController::class, 'resetPassword'])->name('students.password.update');
        Route::patch('/students/{student}/status', [StudentManagementController::class, 'status'])->name('students.status');
    });
});
