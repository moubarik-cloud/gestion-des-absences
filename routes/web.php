<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AbsenceTypeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\NotificationController;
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

    // Notifications internes
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Calendrier des absences (filtré selon le rôle)
    Route::get('/calendrier', [CalendarController::class, 'index'])->name('calendar.index');

    // Demandes d'absence (filtrées selon le rôle dans AbsenceController)
    Route::resource('absences', AbsenceController::class)->except(['show']);
    Route::get('/absences/{absence}/justificatif', [AbsenceController::class, 'downloadProof'])->name('absences.proof');

    // Espace Admin & Manager
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::resource('shifts', ShiftController::class)->except(['show']);

        Route::patch('/absences/{absence}/approve', [AbsenceController::class, 'approve'])->name('absences.approve');
        Route::patch('/absences/{absence}/reject', [AbsenceController::class, 'reject'])->name('absences.reject');

        // Pointage quotidien (Attendances)
        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::get('/attendances/presents', [AttendanceController::class, 'presents'])->name('attendances.presents');
        Route::get('/attendances/historique', [AttendanceController::class, 'historique'])->name('attendances.historique');

        // Exports CSV & rapport imprimable / PDF
        Route::get('/exports/absences', [ExportController::class, 'absencesCsv'])->name('exports.absences');
        Route::get('/exports/attendances', [ExportController::class, 'attendancesCsv'])->name('exports.attendances');
        Route::get('/employees/{employee}/report', [ExportController::class, 'employeeReport'])->name('employees.report');
    });

    // Administration (Admin uniquement)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::resource('absence-types', AbsenceTypeController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
