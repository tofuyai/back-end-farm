<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\BirdController;
use App\Http\Controllers\Web\BirdTypeController;
use App\Http\Controllers\Web\CageController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\HealthReportController;
use App\Http\Controllers\Web\ProductionController;
use App\Http\Controllers\Web\ScheduleController;
use App\Http\Controllers\Web\TaskController;
use App\Http\Controllers\Web\VaccineRecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard (Admin only role check inside if needed, or use middleware)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shared Routes (Admin & Karyawan)
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::post('tasks/{task}/done', [TaskController::class, 'done'])->name('tasks.done');

    Route::resource('health-reports', HealthReportController::class);
    Route::resource('production', ProductionController::class);

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('birds', BirdController::class);
        Route::resource('cages', CageController::class);
        Route::resource('bird-types', BirdTypeController::class);
        Route::resource('schedules', ScheduleController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('vaccine-records', VaccineRecordController::class);
    });

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
