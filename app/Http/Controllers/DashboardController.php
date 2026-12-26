<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $date = now()->toDateString();
        $periodDays = 30;
        $periodStart = now()->subDays($periodDays - 1)->toDateString();

        // Tableau de bord personnel pour les employés
        if ($user->isEmployee()) {
            $linkedEmployee = $user->employee?->load('shift');

            if ($linkedEmployee) {
                $absenceCounts = Absence::where('employee_id', $linkedEmployee->id)
                    ->selectRaw('statut, COUNT(*) as total')
                    ->groupBy('statut')
                    ->pluck('total', 'statut');

                $recentAbsences = Absence::where('employee_id', $linkedEmployee->id)
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();

                $periodPresent = Attendance::where('employee_id', $linkedEmployee->id)
                    ->whereBetween('date', [$periodStart, $date])
                    ->where('statut', 'present')
                    ->count();

                $periodAbsent = Attendance::where('employee_id', $linkedEmployee->id)
                    ->whereBetween('date', [$periodStart, $date])
                    ->where('statut', 'absent')
                    ->count();
            } else {
                $absenceCounts = collect();
                $recentAbsences = collect();
                $periodPresent = 0;
                $periodAbsent = 0;
            }

            $periodTotal = $periodPresent + $periodAbsent;
            $periodPresenceRate = $periodTotal > 0 ? round(($periodPresent / $periodTotal) * 100, 1) : 0;

            return view('dashboard-employee', compact(
                'date',
                'linkedEmployee',
                'absenceCounts',
                'recentAbsences',
                'periodDays',
                'periodPresent',
                'periodAbsent',
                'periodTotal',
                'periodPresenceRate'
            ));
        }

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
