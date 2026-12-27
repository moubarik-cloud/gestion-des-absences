<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);
        $linkedEmployee = $user->employee;

        $monthParam = $request->query('month');
        try {
            $currentMonth = $monthParam
                ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $currentMonth = now()->startOfMonth();
        }

        $gridStart = $currentMonth->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $currentMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $departmentId = $request->query('department_id');

        $absences = collect();
        if ($canManage || $linkedEmployee) {
            $absences = Absence::with(['employee.department', 'absenceType'])
                ->where('statut', '!=', 'refuse')
                ->whereDate('date_debut', '<=', $gridEnd->toDateString())
                ->whereDate('date_fin', '>=', $gridStart->toDateString())
                ->when(! $canManage, fn ($query) => $query->where('employee_id', $linkedEmployee->id))
                ->when($canManage && $departmentId, fn ($query) => $query->whereHas(
                    'employee',
                    fn ($empQuery) => $empQuery->where('department_id', $departmentId)
                ))
                ->orderBy('date_debut')
                ->get();
        }

        // Indexer les absences par jour (YYYY-MM-DD)
        $absencesByDay = [];
        foreach ($absences as $absence) {
            $start = Carbon::parse($absence->date_debut)->max($gridStart);
            $end = Carbon::parse($absence->date_fin)->min($gridEnd);

            for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
                $absencesByDay[$day->toDateString()][] = $absence;
            }
        }

        $days = [];
        for ($day = $gridStart->copy(); $day->lte($gridEnd); $day->addDay()) {
            $days[] = $day->copy();
        }

        $departments = $canManage ? Department::orderBy('nom')->get() : collect();

        return view('calendar.index', compact(
            'currentMonth',
            'days',
            'absencesByDay',
            'departments',
            'departmentId',
            'canManage',
            'linkedEmployee'
        ));
    }
}
