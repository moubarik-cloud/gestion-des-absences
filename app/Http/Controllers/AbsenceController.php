<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Employee;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index()
    {
        $absences = Absence::with('employee.shift')
            ->orderByDesc('id')
            ->get();

        return view('absences.index', compact('absences'));
    }

    public function create()
    {
        $employees = Employee::orderBy('nom')->get();

        return view('absences.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['statut'] = 'en_attente';

        Absence::create($validated);

        return redirect()->route('absences.index')
            ->with('success', 'Absence enregistrée avec succès.');
    }

    public function edit(string $id)
    {
        $absence = Absence::findOrFail($id);
        $employees = Employee::orderBy('nom')->get();

        return view('absences.edit', compact('absence', 'employees'));
    }

    public function update(Request $request, string $id)
    {
        $absence = Absence::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $absence->update($validated);

        return redirect()->route('absences.index')
            ->with('success', 'Absence modifiée avec succès.');
    }

    public function destroy(string $id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return redirect()->route('absences.index')
            ->with('success', 'Absence supprimée avec succès.');
    }
}