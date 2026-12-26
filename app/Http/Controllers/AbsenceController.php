<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);
        $linkedEmployee = $user->employee;

        if (! $canManage && ! $linkedEmployee) {
            $absences = collect();
            $counts = collect();

            return view('absences.index', compact('absences', 'counts', 'canManage', 'linkedEmployee'));
        }

        $baseQuery = Absence::query()
            ->when(! $canManage, fn ($query) => $query->where('employee_id', $linkedEmployee->id));

        $absences = (clone $baseQuery)
            ->with('employee.shift')
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->orderByDesc('id')
            ->get();

        // Nombre de demandes par statut (onglets de filtre)
        $counts = (clone $baseQuery)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('absences.index', compact('absences', 'counts', 'canManage', 'linkedEmployee'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);
        $linkedEmployee = $user->employee;

        $employees = $canManage
            ? Employee::orderBy('nom')->get()
            : ($linkedEmployee ? collect([$linkedEmployee]) : collect());

        return view('absences.create', compact('employees', 'canManage', 'linkedEmployee'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);

        if (! $canManage && ! $user->employee) {
            return redirect()
                ->route('absences.index')
                ->with('error', 'Votre compte n\'est pas encore lié à un profil employé. Contactez un administrateur.');
        }

        $rules = [
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];

        if ($canManage) {
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        $validated = $request->validate($rules);

        if (! $canManage) {
            $validated['employee_id'] = $user->employee->id;
        }

        $validated['statut'] = 'en_attente';

        Absence::create($validated);

        return redirect()->route('absences.index')
            ->with('success', 'Absence enregistrée avec succès.');
    }

    public function edit(Request $request, string $id)
    {
        $absence = Absence::findOrFail($id);
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);

        if (! $canManage && ($absence->employee_id !== $user->employee?->id || $absence->statut !== 'en_attente')) {
            abort(403, 'Accès non autorisé.');
        }

        $employees = $canManage
            ? Employee::orderBy('nom')->get()
            : collect([$user->employee]);

        return view('absences.edit', compact('absence', 'employees', 'canManage'));
    }

    public function update(Request $request, string $id)
    {
        $absence = Absence::findOrFail($id);
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);

        if (! $canManage && ($absence->employee_id !== $user->employee?->id || $absence->statut !== 'en_attente')) {
            abort(403, 'Accès non autorisé.');
        }

        $rules = [
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];

        if ($canManage) {
            $rules['employee_id'] = 'required|exists:employees,id';
            $rules['statut'] = 'sometimes|in:en_attente,approuve,refuse';
        }

        $validated = $request->validate($rules);

        if (! $canManage) {
            $validated['employee_id'] = $user->employee->id;
            unset($validated['statut']);
        }

        $absence->update($validated);

        return redirect()->route('absences.index')
            ->with('success', 'Absence modifiée avec succès.');
    }

    public function destroy(Request $request, string $id)
    {
        $absence = Absence::findOrFail($id);
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);

        if (! $canManage && ($absence->employee_id !== $user->employee?->id || $absence->statut !== 'en_attente')) {
            abort(403, 'Accès non autorisé.');
        }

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
