<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\Absence;

class DashboardController extends Controller
{
    public function index()
    {
        $date = now()->toDateString();

        $totalEmployees = Employee::count();
        $totalShifts = Shift::count();

        $present = Attendance::where('date', $date)
            ->where('statut', 'present')
            ->count();

        $absent = Attendance::where('date', $date)
            ->where('statut', 'absent')
            ->count();

        $totalPointages = $present + $absent;

        $presencePercentage = $totalPointages > 0
            ? round(($present / $totalPointages) * 100, 1)
            : 0;

        $absencePercentage = $totalPointages > 0
            ? round(($absent / $totalPointages) * 100, 1)
            : 0;

        $recentAbsences = Absence::with('employee')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'date',
            'totalEmployees',
            'totalShifts',
            'present',
            'absent',
            'presencePercentage',
            'absencePercentage',
            'recentAbsences'
        ));
    }
}