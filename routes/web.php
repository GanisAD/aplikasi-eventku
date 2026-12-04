<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PanitiaController;
use Illuminate\Support\Facades\Route;

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // // Attendance by code (all authenticated users)
    // Route::get('/attendance', [AttendanceController::class, 'showForm'])->name('attendance.form');
    // Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.submit');

    // Committee (Panitia) Portal & Authenticated Self Check-In
    Route::get('/my-attendance', [PanitiaController::class, 'index'])->name('panitia.dashboard');
    Route::post('/my-attendance/checkin', [CheckinController::class, 'checkinManual'])->name('panitia.checkin.manual');
    Route::get('/checkin/{token}', [CheckinController::class, 'checkinByQr'])->name('checkin.form');

    // Admin-only Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        Route::resource('events', EventController::class)->except(['create', 'edit']);
        Route::post('/events/{event}/toggle-checkin', [EventController::class, 'toggleCheckin'])->name('events.toggle-checkin');

        Route::resource('committees', CommitteeController::class)->except(['create', 'edit', 'show']);

        Route::prefix('events/{event}/attendances')->name('events.attendances.')->group(function () {
            Route::post('/assign', [AttendanceController::class, 'assign'])->name('assign');
            Route::put('/bulk-update', [AttendanceController::class, 'bulkUpdate'])->name('bulk-update');
            Route::delete('/{committee}', [AttendanceController::class, 'destroy'])->name('destroy');
        });
    });
});
