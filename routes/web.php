<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource('events', EventController::class)->except(['create', 'edit']);
Route::resource('committees', CommitteeController::class)->except(['create', 'edit', 'show']);

Route::prefix('events/{event}/attendances')->name('events.attendances.')->group(function () {
    Route::post('/assign', [AttendanceController::class, 'assign'])->name('assign');
    Route::put('/bulk-update', [AttendanceController::class, 'bulkUpdate'])->name('bulk-update');
    Route::delete('/{committee}', [AttendanceController::class, 'destroy'])->name('destroy');
});
