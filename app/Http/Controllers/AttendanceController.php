<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => 'sometimes|required|date',
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        $employees = Employee::with(['shift', 'department'])
            ->orderBy('shift_id')
            ->orderBy('nom')
            ->get();

        $attendances = Attendance::where('date', $date)
            ->get()
            ->keyBy('employee_id');

        // Absences approuvées couvrant cette date (pré-remplissage automatique)
        $approvedAbsences = Absence::with('absenceType')
            ->where('statut', 'approuve')
            ->whereDate('date_debut', '<=', $date)
            ->whereDate('date_fin', '>=', $date)
            ->get()
            ->keyBy('employee_id');

        return view('attendances.index', compact(
            'employees',
            'attendances',
            'approvedAbsences',
            'date'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,retard,en_conge',
            'heure_arrivee' => 'nullable|array',
            'heure_arrivee.*' => 'nullable|date_format:H:i',
            'heure_depart' => 'nullable|array',
            'heure_depart.*' => 'nullable|date_format:H:i',
            'note' => 'nullable|array',
            'note.*' => 'nullable|string|max:255',
        ]);

        $employees = Employee::with('shift')
            ->whereIn('id', array_keys($validated['attendance']))
            ->get()
            ->keyBy('id');

        foreach ($validated['attendance'] as $employeeId => $statut) {
            $employee = $employees->get($employeeId);
            if (! $employee) {
                continue;
            }

            $heureArrivee = $validated['heure_arrivee'][$employeeId] ?? null;
            $heureDepart = $validated['heure_depart'][$employeeId] ?? null;
            $note = $validated['note'][$employeeId] ?? null;

            // Détection automatique de retard par rapport à l'heure de début du shift
            if ($statut === Attendance::STATUT_PRESENT && $heureArrivee && $employee->shift?->heure_debut) {
                $shiftStart = substr((string) $employee->shift->heure_debut, 0, 5);
                if ($heureArrivee > $shiftStart) {
                    $statut = Attendance::STATUT_RETARD;
                }
            }

            Attendance::updateOrCreate(
                [
                    'employee_id' => $employeeId,
                    'date' => $validated['date'],
                ],
                [
                    'statut' => $statut,
                    'heure_arrivee' => $heureArrivee ?: null,
                    'heure_depart' => $heureDepart ?: null,
                    'note' => $note ?: null,
                ]
            );
        }

        return redirect()
            ->route('attendances.index', ['date' => $validated['date']])
            ->with('success', 'Les présences ont été enregistrées.');
    }

    public function presents(Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        return redirect()->route('attendances.historique', [
            'date_debut' => $date,
            'date_fin' => $date,
            'statut' => Attendance::STATUT_PRESENT,
        ]);
    }

    public function historique(Request $request)
    {
        $validated = $request->validate([
            'date' => 'nullable|date',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'statut' => 'nullable|in:present,absent,retard,en_conge',
            'department_id' => 'nullable|exists:departments,id',
            'employee_id' => 'nullable|exists:employees,id',
            'shift_id' => 'nullable|exists:shifts,id',
        ]);

        $dateDebut = $validated['date_debut'] ?? $validated['date'] ?? now()->toDateString();
        $dateFin = $validated['date_fin'] ?? $validated['date'] ?? $dateDebut;

        if ($dateFin < $dateDebut) {
            [$dateDebut, $dateFin] = [$dateFin, $dateDebut];
        }

        $baseQuery = Attendance::query()
            ->whereBetween('date', [$dateDebut, $dateFin])
            ->when(! empty($validated['statut']), fn ($query) => $query->where('statut', $validated['statut']))
            ->when(! empty($validated['employee_id']), fn ($query) => $query->where('employee_id', $validated['employee_id']))
            ->when(! empty($validated['department_id']), fn ($query) => $query->whereHas(
                'employee',
                fn ($emp) => $emp->where('department_id', $validated['department_id'])
            ))
            ->when(! empty($validated['shift_id']), fn ($query) => $query->whereHas(
                'employee',
                fn ($emp) => $emp->where('shift_id', $validated['shift_id'])
            ));

        $summaryCounts = (clone $baseQuery)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $totalCount = (int) $summaryCounts->sum();

        $attendances = (clone $baseQuery)
            ->with(['employee.shift', 'employee.department'])
            ->orderByDesc('date')
            ->orderBy('statut')
            ->paginate(20)
            ->withQueryString();

        $departments = Department::orderBy('nom')->get();
        $employees = Employee::orderBy('nom')->orderBy('prenom')->get();
        $shifts = Shift::orderBy('nom')->get();

        return view('attendances.historique', compact(
            'attendances',
            'dateDebut',
            'dateFin',
            'validated',
            'summaryCounts',
            'totalCount',
            'departments',
            'employees',
            'shifts'
        ));
    }
}
