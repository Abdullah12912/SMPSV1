<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\ActivitySessionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\HalaqahController;
use App\Http\Controllers\PerizinanController;
use App\Http\Controllers\KasusPembinaanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SanksiController;
use Illuminate\Support\Facades\Route;

// Redirect welcome page to Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Main Authenticated Web App Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Unified Role Dashboard Routing
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Student Management
    Route::post('santri/import-csv', [SantriController::class, 'importCsv'])->name('santri.import-csv');
    Route::resource('santri', SantriController::class);

    // 2. Attendance & Sessions
    Route::resource('session', ActivitySessionController::class);
    Route::patch('attendance/{attendance}/status', [AttendanceController::class, 'updateStatus'])->name('attendance.update-status');

    // 3. Halaqah & Tahfidz
    Route::resource('halaqah', HalaqahController::class);

    // 4. Leave Approvals / Perizinan
    Route::patch('perizinan/{perizinan}/approve', [PerizinanController::class, 'approve'])->name('perizinan.approve');
    Route::patch('perizinan/{perizinan}/reject', [PerizinanController::class, 'reject'])->name('perizinan.reject');
    Route::resource('perizinan', PerizinanController::class);

    // 5. Violations Tracking
    Route::resource('violation', ViolationController::class);

    // 6. Counseling & Case Pembinaan
    Route::post('pembinaan/{kasus}/log', [KasusPembinaanController::class, 'storeLog'])->name('pembinaan.store-log');
    Route::resource('pembinaan', KasusPembinaanController::class);

    // 7. Discipline Sanksi
    Route::post('sanksi', [SanksiController::class, 'store'])->name('sanksi.store');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
