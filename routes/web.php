<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Demandes d'absence (filtrées selon le rôle dans AbsenceController)
    Route::resource('absences', AbsenceController::class)->except(['show']);

    // Espace Admin & Manager
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::resource('shifts', ShiftController::class)->except(['show']);

        Route::patch('/absences/{absence}/approve', [AbsenceController::class, 'approve'])->name('absences.approve');
        Route::patch('/absences/{absence}/reject', [AbsenceController::class, 'reject'])->name('absences.reject');

        // Pointage quotidien (Attendances)
        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::get('/attendances/historique', [AttendanceController::class, 'historique'])->name('attendances.historique');
    });

    // Administration des utilisateurs (Admin uniquement)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
