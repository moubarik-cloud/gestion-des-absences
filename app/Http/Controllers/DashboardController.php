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

        if ($user->isEmployee()) {
            $linkedEmployee = $user->employee?->load(['shift', 'department']);

            if ($linkedEmployee) {
                $absenceCounts = Absence::where('employee_id', $linkedEmployee->id)
                    ->selectRaw('statut, COUNT(*) as total')
                    ->groupBy('statut')
                    ->pluck('total', 'statut');

                $recentAbsences = Absence::with('absenceType')
                    ->where('employee_id', $linkedEmployee->id)
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();

                $periodCounts = Attendance::where('employee_id', $linkedEmployee->id)
                    ->whereBetween('date', [$periodStart, $date])
                    ->selectRaw('statut, COUNT(*) as total')
                    ->groupBy('statut')
                    ->pluck('total', 'statut');

                $periodPresent = (int) ($periodCounts['present'] ?? 0) + (int) ($periodCounts['retard'] ?? 0);
                $periodAbsent = (int) ($periodCounts['absent'] ?? 0) + (int) ($periodCounts['en_conge'] ?? 0);
                $usedLeaveDays = $linkedEmployee->usedLeaveDays();
                $remainingLeaveDays = $linkedEmployee->remainingLeaveDays();
            } else {
                $absenceCounts = collect();
                $recentAbsences = collect();
                $periodPresent = 0;
                $periodAbsent = 0;
                $usedLeaveDays = 0;
                $remainingLeaveDays = 0;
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
                'periodPresenceRate',
                'usedLeaveDays',
                'remainingLeaveDays'
            ));
        }

        $totalEmployees = Employee::count();
        $totalShifts = Shift::count();

        $todayCounts = Attendance::where('date', $date)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $present = (int) ($todayCounts['present'] ?? 0);
        $retard = (int) ($todayCounts['retard'] ?? 0);
        $absent = (int) ($todayCounts['absent'] ?? 0);
        $enConge = (int) ($todayCounts['en_conge'] ?? 0);

        $totalPointages = $present + $retard + $absent + $enConge;

        $presencePercentage = $totalPointages > 0
            ? round((($present + $retard) / $totalPointages) * 100, 1)
            : 0;

        $absencePercentage = $totalPointages > 0
            ? round((($absent + $enConge) / $totalPointages) * 100, 1)
            : 0;

        $periodCounts = Attendance::whereBetween('date', [$periodStart, $date])
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $periodPresent = (int) ($periodCounts['present'] ?? 0) + (int) ($periodCounts['retard'] ?? 0);
        $periodAbsent = (int) ($periodCounts['absent'] ?? 0) + (int) ($periodCounts['en_conge'] ?? 0);
        $periodTotal = $periodPresent + $periodAbsent;

        $periodPresenceRate = $periodTotal > 0
            ? round(($periodPresent / $periodTotal) * 100, 1)
            : 0;

        $periodAbsenceRate = $periodTotal > 0
            ? round(100 - $periodPresenceRate, 1)
            : 0;

        // Regroupement par Département (repli sur le poste si aucun département n'est assigné)
        $employeeStats = Employee::query()
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->leftJoin('attendances', function ($join) use ($periodStart, $date) {
                $join->on('attendances.employee_id', '=', 'employees.id')
                    ->whereBetween('attendances.date', [$periodStart, $date]);
            })
            ->groupBy('employees.id', 'employees.poste', 'departments.nom')
            ->selectRaw("COALESCE(departments.nom, employees.poste) as groupe_label, SUM(CASE WHEN attendances.statut IN ('present', 'retard') THEN 1 ELSE 0 END) as presents, SUM(CASE WHEN attendances.statut IN ('absent', 'en_conge') THEN 1 ELSE 0 END) as absents")
            ->get();

        $groupStats = $employeeStats
            ->groupBy(fn ($row) => mb_strtolower(trim((string) $row->groupe_label)) ?: 'non défini')
            ->map(fn ($rows) => [
                'label' => trim((string) $rows->first()->groupe_label) ?: 'Non défini',
                'presents' => (int) $rows->sum('presents'),
                'absents' => (int) $rows->sum('absents'),
                'employes' => $rows->count(),
            ])
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $groupMax = max(1, (int) $groupStats->max(fn ($groupe) => max($groupe['presents'], $groupe['absents'])));
        $groupAxisMax = max(4, (int) (ceil($groupMax / 0.9 / 4) * 4));

        return view('dashboard', compact(
            'date',
            'totalEmployees',
            'totalShifts',
            'present',
            'retard',
            'absent',
            'enConge',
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
