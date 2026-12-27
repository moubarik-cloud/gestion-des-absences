<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function absencesCsv(Request $request): StreamedResponse
    {
        $absences = Absence::with(['employee.department', 'employee.shift', 'absenceType', 'validator'])
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->when($request->filled('absence_type_id'), fn ($query) => $query->where('absence_type_id', $request->absence_type_id))
            ->when($request->filled('department_id'), fn ($query) => $query->whereHas(
                'employee',
                fn ($emp) => $emp->where('department_id', $request->department_id)
            ))
            ->when($request->filled('date_debut'), fn ($query) => $query->whereDate('date_fin', '>=', $request->date_debut))
            ->when($request->filled('date_fin'), fn ($query) => $query->whereDate('date_debut', '<=', $request->date_fin))
            ->orderByDesc('date_debut')
            ->get();

        $filename = 'absences_'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($absences): void {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 pour ouverture correcte des accents dans Excel
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Matricule', 'Employé', 'Département', 'Shift', 'Type', 'Date début', 'Date fin', 'Jours', 'Motif', 'Statut', 'Validé par', 'Motif refus'], ';');

            foreach ($absences as $absence) {
                fputcsv($handle, [
                    $absence->employee?->matricule ?? '',
                    trim(($absence->employee?->prenom ?? '').' '.($absence->employee?->nom ?? '')),
                    $absence->employee?->department?->nom ?? '',
                    $absence->employee?->shift?->nom ?? '',
                    $absence->absenceType?->nom ?? 'Standard',
                    $absence->date_debut,
                    $absence->date_fin,
                    $absence->durationDays(),
                    $absence->motif,
                    $absence->statusLabel(),
                    $absence->validator?->name ?? '',
                    $absence->motif_refus ?? '',
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function attendancesCsv(Request $request): StreamedResponse
    {
        $dateDebut = $request->query('date_debut', $request->query('date', now()->toDateString()));
        $dateFin = $request->query('date_fin', $request->query('date', $dateDebut));

        $attendances = Attendance::with(['employee.department', 'employee.shift'])
            ->whereBetween('date', [$dateDebut, $dateFin])
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->when($request->filled('employee_id'), fn ($query) => $query->where('employee_id', $request->employee_id))
            ->when($request->filled('department_id'), fn ($query) => $query->whereHas(
                'employee',
                fn ($emp) => $emp->where('department_id', $request->department_id)
            ))
            ->orderByDesc('date')
            ->orderBy('statut')
            ->get();

        $filename = "pointages_{$dateDebut}_{$dateFin}.csv";

        return response()->streamDownload(function () use ($attendances): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Date', 'Matricule', 'Employé', 'Département', 'Shift', 'Statut', 'Heure arrivée', 'Heure départ', 'Note'], ';');

            foreach ($attendances as $attendance) {
                fputcsv($handle, [
                    $attendance->date,
                    $attendance->employee?->matricule ?? '',
                    trim(($attendance->employee?->prenom ?? '').' '.($attendance->employee?->nom ?? '')),
                    $attendance->employee?->department?->nom ?? '',
                    $attendance->employee?->shift?->nom ?? '',
                    $attendance->statutLabel(),
                    $attendance->heure_arrivee ?? '',
                    $attendance->heure_depart ?? '',
                    $attendance->note ?? '',
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function employeeReport(Request $request, Employee $employee)
    {
        $monthParam = $request->query('month');
        try {
            $month = $monthParam
                ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $month = now()->startOfMonth();
        }

        $start = $month->copy()->startOfMonth()->toDateString();
        $end = $month->copy()->endOfMonth()->toDateString();

        $employee->load(['shift', 'department', 'user']);

        $attendances = $employee->attendances()
            ->whereBetween('date', [$start, $end])
            ->orderBy('date')
            ->get();

        $absences = $employee->absences()
            ->with('absenceType')
            ->whereDate('date_debut', '<=', $end)
            ->whereDate('date_fin', '>=', $start)
            ->orderBy('date_debut')
            ->get();

        $usedLeaveDays = $employee->usedLeaveDays($month->year);
        $remainingLeaveDays = $employee->remainingLeaveDays($month->year);

        return view('exports.employee-report', compact(
            'employee',
            'month',
            'attendances',
            'absences',
            'usedLeaveDays',
            'remainingLeaveDays'
        ));
    }
}
