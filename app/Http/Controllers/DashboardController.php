<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\Attendance;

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

        // Dernier mois = les 30 derniers jours (aujourd'hui inclus), calculés sur le pointage
        $periodDays = 30;
        $periodStart = now()->subDays($periodDays - 1)->toDateString();

        $periodPresent = Attendance::whereBetween('date', [$periodStart, $date])
            ->where('statut', 'present')
            ->count();

        $periodAbsent = Attendance::whereBetween('date', [$periodStart, $date])
            ->where('statut', 'absent')
            ->count();

        $periodTotal = $periodPresent + $periodAbsent;

        $periodPresenceRate = $periodTotal > 0
            ? round(($periodPresent / $periodTotal) * 100, 1)
            : 0;

        $periodAbsenceRate = $periodTotal > 0
            ? round(100 - $periodPresenceRate, 1)
            : 0;

        // Présences et absences par groupe (= poste de l'employé : IT, Informatique, RH...) sur la même période
        $employeeStats = Employee::query()
            ->leftJoin('attendances', function ($join) use ($periodStart, $date) {
                $join->on('attendances.employee_id', '=', 'employees.id')
                    ->whereBetween('attendances.date', [$periodStart, $date]);
            })
            ->groupBy('employees.id', 'employees.poste')
            ->selectRaw("employees.poste, SUM(CASE WHEN attendances.statut = 'present' THEN 1 ELSE 0 END) as presents, SUM(CASE WHEN attendances.statut = 'absent' THEN 1 ELSE 0 END) as absents")
            ->get();

        // Regroupement insensible à la casse et aux espaces ("IT", "it " et "It" forment un seul groupe)
        $groupStats = $employeeStats
            ->groupBy(fn ($row) => mb_strtolower(trim($row->poste)) ?: 'non défini')
            ->map(fn ($rows) => [
                'label' => trim($rows->first()->poste) ?: 'Non défini',
                'presents' => (int) $rows->sum('presents'),
                'absents' => (int) $rows->sum('absents'),
                'employes' => $rows->count(),
            ])
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        // Échelle de l'axe vertical : multiple de 4, avec une marge pour afficher les valeurs au-dessus des barres
        $groupMax = max(1, (int) $groupStats->max(fn ($groupe) => max($groupe['presents'], $groupe['absents'])));
        $groupAxisMax = max(4, (int) (ceil($groupMax / 0.9 / 4) * 4));

        return view('dashboard', compact(
            'date',
            'totalEmployees',
            'totalShifts',
            'present',
            'absent',
            'presencePercentage',
            'absencePercentage',
            'periodDays',
            'periodPresent',
            'periodAbsent',
            'periodTotal',
            'periodPresenceRate',
            'periodAbsenceRate',
            'groupStats',
            'groupAxisMax'
        ));
    }
}
