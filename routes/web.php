<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AcademicController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\AttendanceController;
use App\Http\Controllers\User\ReportController;

// Jika Anda belum membuat file controller ini, biarkan dikomentari dulu agar tidak error
// use App\Http\Controllers\User\SemesterUpdateController; 

// =========================================================
// 1. RUTE HOMEPAGE (LOGIN)
// =========================================================
Route::get('/', function () {
    return view('auth.login');
})->name('homepage');

Route::get('/login', function () {
    return redirect()->route('homepage');
});

// =========================================================
// 2. RUTE USER (AUTH ONLY) - ZONA BEBAS
// =========================================================
Route::middleware(['auth'])->group(function () {
    
    // --- [PERBAIKAN UTAMA: MENAMBAHKAN RUTE PENDING] ---
    // Rute ini WAJIB ADA agar Controller Register tidak error
    Route::get('/account-pending', function () {
        return view('user.pending'); // Pastikan file view ini ada
    })->name('user.pending');

    Route::get('/account-rejected', function () {
        return view('user.rejected'); // Pastikan file view ini ada
    })->name('user.rejected');

    Route::get('/semester-update', [\App\Http\Controllers\User\SemesterUpdateController::class, 'edit'])->name('user.semester.edit');
    Route::post('/semester-update', [\App\Http\Controllers\User\SemesterUpdateController::class, 'update'])->name('user.semester.update');
    // ---------------------------------------------------

    /* // Jika nanti Anda ingin pakai fitur Update Semester, uncomment ini:
    Route::get('/semester-update', [SemesterUpdateController::class, 'edit'])->name('user.semester.edit');
    Route::post('/semester-update', [SemesterUpdateController::class, 'update'])->name('user.semester.update');
    */

    // Rute Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =========================================================
// 3. RUTE DASHBOARD UTAMA (PROTECTED)
// =========================================================
// Middleware 'user.valid' dihapus sementara agar Anda bisa masuk dashboard dulu
// Nanti aktifkan lagi jika fitur Semester Update sudah siap.
Route::middleware(['auth', 'verified', 'user.valid'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.home');
    Route::get('/dashboard/monitoring', [DashboardController::class, 'monitoring'])->name('dashboard.monitoring');

    // Aksi User (Monitoring & Report)
    Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/{schedule}', [AttendanceController::class, 'create'])->name('create');
        Route::post('/{schedule}', [AttendanceController::class, 'store'])->name('store');
    });

    Route::prefix('dashboard/report')->name('dashboard.report.')->group(function () {
        Route::get('/', [DashboardController::class, 'reportIndex'])->name('index'); 
        Route::get('/{location}', [ReportController::class, 'show'])->name('show');
        Route::get('/{location}/create', [ReportController::class, 'create'])->name('create');
        Route::post('/store', [ReportController::class, 'store'])->name('store');
    });
});


// =========================================================
// 4. GROUP ROUTE ADMIN
// =========================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/', function () { return redirect()->route('admin.home'); });
    Route::get('/home', [AdminController::class, 'index'])->name('home');

    // Report
    Route::get('/reports', [AdminController::class, 'reportIndex'])->name('reports.index');
    Route::patch('/reports/{id}/status', [AdminController::class, 'updateReportStatus'])->name('reports.update-status');
    Route::get('/reports/{location}', [AdminController::class, 'reportShow'])->name('reports.show');
    Route::delete('/reports/{id}', [AdminController::class, 'reportDestroy'])->name('reports.destroy');

    // Monitoring
    Route::get('/monitoring', [AdminController::class, 'monitoringIndex'])->name('monitoring.index');
    Route::delete('/monitoring/{id}', [AdminController::class, 'monitoringDestroy'])->name('monitoring.destroy');

    // Profile Admin
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::patch('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/photo', [AdminController::class, 'deleteProfilePhoto'])->name('profile.photo.delete');

    // Verifikasi User
    Route::get('/users/pending', [UserController::class, 'pending'])->name('users.pending');
    Route::post('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::delete('/users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');

    // Manajemen Akademik
    Route::prefix('academic')->name('academic.')->group(function () {
        Route::get('/', [AcademicController::class, 'index'])->name('index');
        Route::post('/period', [AcademicController::class, 'storePeriod'])->name('period.store');
        Route::post('/period/{id}/activate', [AcademicController::class, 'togglePeriod'])->name('period.activate');
        Route::post('/period/{id}/deactivate', [AcademicController::class, 'deactivatePeriod'])->name('period.deactivate');
        Route::post('/class', [AcademicController::class, 'storeClass'])->name('class.store');
        Route::delete('/class/{id}', [AcademicController::class, 'destroyClass'])->name('class.destroy');
        Route::post('/lecturer', [AcademicController::class, 'storeLecturer'])->name('lecturer.store');
        Route::post('/course', [AcademicController::class, 'storeCourse'])->name('course.store');
        Route::post('/room', [AcademicController::class, 'storeRoom'])->name('room.store');
    });

    // Manajemen Jadwal
    Route::prefix('schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/', [ScheduleController::class, 'store'])->name('store');
        Route::put('/{id}', [ScheduleController::class, 'update'])->name('update'); 
        Route::delete('/{id}', [ScheduleController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';