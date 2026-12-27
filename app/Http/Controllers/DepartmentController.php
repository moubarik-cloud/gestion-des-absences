<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('manager')
            ->withCount('employees')
            ->orderBy('nom')
            ->get();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $managers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_MANAGER])
            ->orderBy('name')
            ->get();

        return view('departments.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:departments,nom'],
            'description' => ['nullable', 'string', 'max:1000'],
            'manager_id' => ['nullable', 'exists:users,id'],
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département créé avec succès.');
    }

    public function edit(Department $department)
    {
        $managers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_MANAGER])
            ->orderBy('name')
            ->get();

        return view('departments.edit', compact('department', 'managers'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', Rule::unique('departments', 'nom')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'manager_id' => ['nullable', 'exists:users,id'],
        ]);

        $department->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département modifié avec succès.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département supprimé avec succès.');
    }
}
