<?php

namespace App\Http\Controllers;

use App\Models\AbsenceType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsenceTypeController extends Controller
{
    public function index()
    {
        $types = AbsenceType::withCount('absences')
            ->orderBy('nom')
            ->get();

        return view('absence-types.index', compact('types'));
    }

    public function create()
    {
        $colors = AbsenceType::COLORS;

        return view('absence-types.create', compact('colors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:absence_types,nom'],
            'couleur' => ['required', Rule::in(array_keys(AbsenceType::COLORS))],
        ]);

        $validated['justificatif_requis'] = $request->boolean('justificatif_requis');
        $validated['deduit_du_solde'] = $request->boolean('deduit_du_solde');

        AbsenceType::create($validated);

        return redirect()
            ->route('absence-types.index')
            ->with('success', 'Type d\'absence ajouté avec succès.');
    }

    public function edit(AbsenceType $absenceType)
    {
        $colors = AbsenceType::COLORS;

        return view('absence-types.edit', compact('absenceType', 'colors'));
    }

    public function update(Request $request, AbsenceType $absenceType)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', Rule::unique('absence_types', 'nom')->ignore($absenceType->id)],
            'couleur' => ['required', Rule::in(array_keys(AbsenceType::COLORS))],
        ]);

        $validated['justificatif_requis'] = $request->boolean('justificatif_requis');
        $validated['deduit_du_solde'] = $request->boolean('deduit_du_solde');

        $absenceType->update($validated);

        return redirect()
            ->route('absence-types.index')
            ->with('success', 'Type d\'absence modifié avec succès.');
    }

    public function destroy(AbsenceType $absenceType)
    {
        $absenceType->delete();

        return redirect()
            ->route('absence-types.index')
            ->with('success', 'Type d\'absence supprimé avec succès.');
    }
}
