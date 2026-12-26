<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // Afficher la liste des employés
    public function index()
    {
        $employees = Employee::with(['shift', 'user'])->latest()->get();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $shifts = Shift::all();
        $users = User::doesntHave('employee')->orderBy('name')->get();

        return view('employees.create', compact('shifts', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|max:255|unique:employees,matricule',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:employees,email',
            'date_embauche' => 'nullable|date',
            'shift_id' => 'nullable|exists:shifts,id',
            'user_id' => ['nullable', 'exists:users,id', Rule::unique('employees', 'user_id')],
        ]);

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employé ajouté avec succès.');
    }

    public function show(string $id)
    {
        $employee = Employee::with(['shift', 'user', 'absences'])->findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $shifts = Shift::all();
        $users = User::where(function ($query) use ($employee): void {
            $query->doesntHave('employee')
                ->orWhere('id', $employee->user_id);
        })
            ->orderBy('name')
            ->get();

        return view('employees.edit', compact('employee', 'shifts', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'matricule' => 'required|string|max:255|unique:employees,matricule,'.$employee->id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:employees,email,'.$employee->id,
            'date_embauche' => 'nullable|date',
            'shift_id' => 'nullable|exists:shifts,id',
            'user_id' => ['nullable', 'exists:users,id', Rule::unique('employees', 'user_id')->ignore($employee->id)],
        ]);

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
