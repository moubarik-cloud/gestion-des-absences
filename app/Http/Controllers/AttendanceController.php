<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => 'sometimes|required|date',
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        $employees = Employee::with('shift')
            ->orderBy('shift_id')
            ->orderBy('nom')
            ->get();

        $attendances = Attendance::where('date', $date)
            ->get()
            ->keyBy('employee_id');

        return view('attendances.index', compact(
            'employees',
            'attendances',
            'date'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent',
        ]);

        foreach ($validated['attendance'] as $employeeId => $statut) {
            if (!Employee::whereKey($employeeId)->exists()) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'employee_id' => $employeeId,
                    'date' => $validated['date'],
                ],
                [
                    'statut' => $statut,
                ]
            );
        }

        return redirect()
            ->route('attendances.index', [
                'date' => $validated['date']
            ])
            ->with('success', 'Les présences ont été enregistrées.');
    }

    public function presents(Request $request)
    {
        $validated = $request->validate([
            'date' => 'sometimes|required|date',
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        $attendances = Attendance::with('employee.shift')
            ->where('date', $date)
            ->where('statut', 'present')
            ->get();

        return view('attendances.presents', compact(
            'attendances',
            'date'
        ));
    }

    public function historique(Request $request)
    {
        $validated = $request->validate([
            'date' => 'sometimes|required|date',
            'statut' => 'nullable|in:present,absent',
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        $query = Attendance::with('employee.shift')
            ->where('date', $date);

        if (!empty($validated['statut'])) {
            $query->where('statut', $validated['statut']);
        }

        $attendances = $query->orderBy('statut')->get();

        return view('attendances.historique', compact(
            'attendances',
            'date',
            'validated'
        ));
    }
}