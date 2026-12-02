<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;

Route::view('/', 'welcome')->name('home');

Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');

Route::get('/staff', [StaffController::class, 'index'])
    ->name('staff.index');

Route::view('/admissions', 'admissions')->name('admissions');

Route::view('/social-media', 'social-media')->name('social-media');

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::middleware(['auth', 'verified', 'can:manage-portal'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('courses', AdminCourseController::class)->except(['show']);
        Route::resource('staff', AdminStaffController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
    });
});

require __DIR__.'/settings.php';

