<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\AbsenceType;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Notifications\AbsenceStatusChangedNotification;
use App\Notifications\NewAbsenceRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);
        $linkedEmployee = $user->employee;
        $absenceTypes = AbsenceType::orderBy('nom')->get();
        $departments = $canManage ? Department::orderBy('nom')->get() : collect();
        $search = trim((string) $request->query('q', ''));

        if (! $canManage && ! $linkedEmployee) {
            $absences = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $counts = collect();

            return view('absences.index', compact(
                'absences',
                'counts',
                'canManage',
                'linkedEmployee',
                'absenceTypes',
                'departments',
                'search'
            ));
        }

        $baseQuery = Absence::query()
            ->when(! $canManage, fn ($query) => $query->where('employee_id', $linkedEmployee->id));

        $absences = (clone $baseQuery)
            ->with(['employee.shift', 'employee.department', 'absenceType', 'validator'])
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->when($request->filled('absence_type_id'), fn ($query) => $query->where('absence_type_id', $request->absence_type_id))
            ->when($canManage && $request->filled('department_id'), fn ($query) => $query->whereHas(
                'employee',
                fn ($emp) => $emp->where('department_id', $request->department_id)
            ))
            ->when($request->filled('date_debut'), fn ($query) => $query->whereDate('date_fin', '>=', $request->date_debut))
            ->when($request->filled('date_fin'), fn ($query) => $query->whereDate('date_debut', '<=', $request->date_fin))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('motif', 'like', "%{$search}%")
                        ->orWhereHas('employee', function ($emp) use ($search): void {
                            $emp->where('nom', 'like', "%{$search}%")
                                ->orWhere('prenom', 'like', "%{$search}%")
                                ->orWhere('matricule', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $counts = (clone $baseQuery)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('absences.index', compact(
            'absences',
            'counts',
            'canManage',
            'linkedEmployee',
            'absenceTypes',
            'departments',
            'search'
        ));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);
        $linkedEmployee = $user->employee;
        $absenceTypes = AbsenceType::orderBy('nom')->get();

        $employees = $canManage
            ? Employee::orderBy('nom')->get()
            : ($linkedEmployee ? collect([$linkedEmployee]) : collect());

        $remainingLeaveDays = $linkedEmployee?->remainingLeaveDays();

        return view('absences.create', compact(
            'employees',
            'canManage',
            'linkedEmployee',
            'absenceTypes',
            'remainingLeaveDays'
        ));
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
            'absence_type_id' => 'nullable|exists:absence_types,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:255',
            'description' => 'nullable|string',
            'justificatif' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        if ($canManage) {
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        $validated = $request->validate($rules);
        $employeeId = $canManage ? (int) $validated['employee_id'] : (int) $user->employee->id;

        if (! empty($validated['absence_type_id'])) {
            $type = AbsenceType::find($validated['absence_type_id']);
            if ($type && $type->justificatif_requis && ! $request->hasFile('justificatif')) {
                return back()
                    ->withInput()
                    ->withErrors(['justificatif' => "Un justificatif est requis pour le type « {$type->nom} »."]);
            }
        }

        if (Absence::overlapsForEmployee($employeeId, $validated['date_debut'], $validated['date_fin'])) {
            return back()
                ->withInput()
                ->withErrors(['date_debut' => 'Cet employé possède déjà une demande d\'absence (en attente ou approuvée) sur cette période.']);
        }

        $data = [
            'employee_id' => $employeeId,
            'absence_type_id' => $validated['absence_type_id'] ?? null,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'motif' => $validated['motif'],
            'description' => $validated['description'] ?? null,
            'statut' => 'en_attente',
        ];

        if ($request->hasFile('justificatif')) {
            $file = $request->file('justificatif');
            $data['justificatif_path'] = Storage::disk('local')->putFile('justificatifs', $file);
            $data['justificatif_nom'] = $file->getClientOriginalName();
        }

        $absence = Absence::create($data);
        $absence->load('employee');

        // Notifier les administrateurs et managers (hors créateur)
        $recipients = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_MANAGER])
            ->where('id', '!=', $user->id)
            ->get();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new NewAbsenceRequestNotification($absence));
        }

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

        $absenceTypes = AbsenceType::orderBy('nom')->get();

        return view('absences.edit', compact('absence', 'employees', 'canManage', 'absenceTypes'));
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
            'absence_type_id' => 'nullable|exists:absence_types,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:255',
            'description' => 'nullable|string',
            'justificatif' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        if ($canManage) {
            $rules['employee_id'] = 'required|exists:employees,id';
            $rules['statut'] = 'sometimes|in:en_attente,approuve,refuse';
            $rules['motif_refus'] = 'nullable|string|max:500';
        }

        $validated = $request->validate($rules);
        $employeeId = $canManage ? (int) $validated['employee_id'] : (int) $user->employee->id;

        if (! empty($validated['absence_type_id'])) {
            $type = AbsenceType::find($validated['absence_type_id']);
            if ($type && $type->justificatif_requis && ! $request->hasFile('justificatif') && ! $absence->justificatif_path) {
                return back()
                    ->withInput()
                    ->withErrors(['justificatif' => "Un justificatif est requis pour le type « {$type->nom} »."]);
            }
        }

        $newStatus = $canManage ? ($validated['statut'] ?? $absence->statut) : $absence->statut;
        if ($newStatus !== 'refuse' && Absence::overlapsForEmployee($employeeId, $validated['date_debut'], $validated['date_fin'], $absence->id)) {
            return back()
                ->withInput()
                ->withErrors(['date_debut' => 'Cet employé possède déjà une demande d\'absence (en attente ou approuvée) sur cette période.']);
        }

        $data = [
            'employee_id' => $employeeId,
            'absence_type_id' => $validated['absence_type_id'] ?? null,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'motif' => $validated['motif'],
            'description' => $validated['description'] ?? null,
        ];

        if ($canManage && isset($validated['statut'])) {
            $data['statut'] = $validated['statut'];
            $data['motif_refus'] = $validated['statut'] === 'refuse' ? ($validated['motif_refus'] ?? null) : null;
            if (in_array($validated['statut'], ['approuve', 'refuse'], true) && $validated['statut'] !== $absence->statut) {
                $data['validated_by'] = $user->id;
                $data['validated_at'] = now();
            }
        }

        if ($request->hasFile('justificatif')) {
            if ($absence->justificatif_path) {
                Storage::disk('local')->delete($absence->justificatif_path);
            }
            $file = $request->file('justificatif');
            $data['justificatif_path'] = Storage::disk('local')->putFile('justificatifs', $file);
            $data['justificatif_nom'] = $file->getClientOriginalName();
        }

        $absence->update($data);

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

        if ($absence->justificatif_path) {
            Storage::disk('local')->delete($absence->justificatif_path);
        }

        $absence->delete();

        return redirect()->route('absences.index')
            ->with('success', 'Absence supprimée avec succès.');
    }

    public function downloadProof(Request $request, Absence $absence)
    {
        $user = $request->user();
        $canManage = $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAGER);

        if (! $canManage && $absence->employee_id !== $user->employee?->id) {
            abort(403, 'Accès non autorisé.');
        }

        if (! $absence->justificatif_path || ! Storage::disk('local')->exists($absence->justificatif_path)) {
            abort(404, 'Justificatif introuvable.');
        }

        return Storage::disk('local')->download(
            $absence->justificatif_path,
            $absence->justificatif_nom ?? basename($absence->justificatif_path)
        );
    }

    public function approve(Request $request, Absence $absence)
    {
        $absence->update([
            'statut' => 'approuve',
            'motif_refus' => null,
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        $employeeUser = $absence->employee?->user;
        if ($employeeUser) {
            $employeeUser->notify(new AbsenceStatusChangedNotification($absence));
        }

        return back()->with('success', 'Demande approuvée.');
    }

    public function reject(Request $request, Absence $absence)
    {
        $validated = $request->validate([
            'motif_refus' => ['nullable', 'string', 'max:500'],
        ]);

        $absence->update([
            'statut' => 'refuse',
            'motif_refus' => $validated['motif_refus'] ?? null,
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        $employeeUser = $absence->employee?->user;
        if ($employeeUser) {
            $employeeUser->notify(new AbsenceStatusChangedNotification($absence));
        }

        return back()->with('success', 'Demande refusée.');
    }
}
