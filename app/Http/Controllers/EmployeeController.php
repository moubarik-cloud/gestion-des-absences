<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Afficher la liste des employés
    public function index()
    {
        $employees = Employee::with('shift')->latest()->get();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $shifts = Shift::all();

        return view('employees.create', compact('shifts'));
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
        ]);

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employé ajouté avec succès.');
    }

    public function show(string $id)
    {
        $employee = Employee::with(['shift', 'absences'])->findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $shifts = Shift::all();

        return view('employees.edit', compact('employee', 'shifts'));
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'matricule' => 'required|string|max:255|unique:employees,matricule,' . $employee->id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:employees,email,' . $employee->id,
            'date_embauche' => 'nullable|date',
            'shift_id' => 'nullable|exists:shifts,id',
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