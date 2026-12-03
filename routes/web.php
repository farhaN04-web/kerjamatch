<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Landing Page (Sementara diarahkan ke login jika belum ada)
Route::get('/', function () {
    return view('auth.login'); 
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Job Seeker Routes
    Route::middleware('role:job_seeker')->prefix('job-seeker')->name('job_seeker.')->group(function () {
        // Halaman Dashboard Utama
        Route::get('/dashboard', [\App\Http\Controllers\JobSeeker\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile/resume', [\App\Http\Controllers\JobSeeker\ProfileController::class, 'generateResume'])->name('profile.resume');
        Route::get('/dashboard', [\App\Http\Controllers\JobSeeker\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/job/{job}', [\App\Http\Controllers\JobSeeker\DashboardController::class, 'show'])->name('jobs.show');
        Route::post('/job/{job}/apply', [\App\Http\Controllers\JobSeeker\ApplicationController::class, 'store'])->name('jobs.apply');

        // Riwayat Lamaran (Auto-Apply)
        Route::get('/applications', [\App\Http\Controllers\JobSeeker\ApplicationController::class, 'index'])->name('applications.index');

        // Rekomendasi SMART
        Route::get('/recommendations', [\App\Http\Controllers\JobSeeker\RecommendationController::class, 'index'])->name('recommendations.index');
        Route::post('/recommendations/calculate', [\App\Http\Controllers\JobSeeker\RecommendationController::class, 'calculate'])->name('recommendations.calculate');

        // Manajemen Profil
        Route::get('/profile', [\App\Http\Controllers\JobSeeker\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\JobSeeker\ProfileController::class, 'update'])->name('profile.update');
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // CRUD Lowongan Pekerjaan
        Route::resource('jobs', \App\Http\Controllers\Admin\JobController::class);

        // Pengelolaan Kriteria dan Bobot SMART (PB-05)
        Route::get('/criteria', [\App\Http\Controllers\Admin\CriterionController::class, 'index'])->name('criteria.index');
        Route::put('/criteria', [\App\Http\Controllers\Admin\CriterionController::class, 'update'])->name('criteria.update');
    });
});