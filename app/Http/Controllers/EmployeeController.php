<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $departmentId = $request->query('department_id');
        $shiftId = $request->query('shift_id');

        $employees = Employee::with(['shift', 'department', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('matricule', 'like', "%{$search}%")
                        ->orWhere('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%")
                        ->orWhere('poste', 'like', "%{$search}%");
                });
            })
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->when($shiftId, fn ($query) => $query->where('shift_id', $shiftId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('nom')->get();
        $shifts = Shift::orderBy('nom')->get();

        return view('employees.index', compact('employees', 'departments', 'shifts', 'search', 'departmentId', 'shiftId'));
    }

    public function create()
    {
        $shifts = Shift::orderBy('nom')->get();
        $departments = Department::orderBy('nom')->get();
        $users = User::doesntHave('employee')->orderBy('name')->get();

        return view('employees.create', compact('shifts', 'departments', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|max:255|unique:employees,matricule',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:employees,email',
            'date_embauche' => 'nullable|date',
            'solde_conges_annuel' => 'nullable|integer|min:0|max:365',
            'shift_id' => 'nullable|exists:shifts,id',
            'user_id' => ['nullable', 'exists:users,id', Rule::unique('employees', 'user_id')],
        ]);

        $validated['solde_conges_annuel'] = $validated['solde_conges_annuel'] ?? 25;

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employé ajouté avec succès.');
    }

    public function show(string $id)
    {
        $employee = Employee::with([
            'shift',
            'department',
            'user',
            'absences' => fn ($query) => $query->with(['absenceType', 'validator'])->orderByDesc('date_debut'),
            'attendances' => fn ($query) => $query->orderByDesc('date')->limit(30),
        ])->findOrFail($id);

        $usedLeaveDays = $employee->usedLeaveDays();
        $remainingLeaveDays = $employee->remainingLeaveDays();

        $periodStart = now()->subDays(29)->toDateString();
        $periodEnd = now()->toDateString();

        $attendanceCounts = $employee->attendances()
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('employees.show', compact(
            'employee',
            'usedLeaveDays',
            'remainingLeaveDays',
            'attendanceCounts'
        ));
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $shifts = Shift::orderBy('nom')->get();
        $departments = Department::orderBy('nom')->get();
        $users = User::where(function ($query) use ($employee): void {
            $query->doesntHave('employee')
                ->orWhere('id', $employee->user_id);
        })
            ->orderBy('name')
            ->get();

        return view('employees.edit', compact('employee', 'shifts', 'departments', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'matricule' => 'required|string|max:255|unique:employees,matricule,'.$employee->id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:employees,email,'.$employee->id,
            'date_embauche' => 'nullable|date',
            'solde_conges_annuel' => 'nullable|integer|min:0|max:365',
            'shift_id' => 'nullable|exists:shifts,id',
            'user_id' => ['nullable', 'exists:users,id', Rule::unique('employees', 'user_id')->ignore($employee->id)],
        ]);

        $validated['solde_conges_annuel'] = $validated['solde_conges_annuel'] ?? $employee->solde_conges_annuel ?? 25;

        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employé modifié avec succès.');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employé supprimé avec succès.');
    }
}
