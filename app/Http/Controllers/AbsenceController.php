<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Employee;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $absences = Absence::with('employee.shift')
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->orderByDesc('id')
            ->get();

        // Nombre de demandes par statut (onglets de filtre)
        $counts = Absence::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('absences.index', compact('absences', 'counts'));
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
            // Le formulaire d'édition envoie déjà ce champ : il doit être enregistré
            'statut' => 'sometimes|in:en_attente,approuve,refuse',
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

    public function approve(Absence $absence)
    {
        $absence->update(['statut' => 'approuve']);

        return back()->with('success', 'Demande approuvée.');
    }

    public function reject(Absence $absence)
    {
        $absence->update(['statut' => 'refuse']);

        return back()->with('success', 'Demande refusée.');
    }
}
