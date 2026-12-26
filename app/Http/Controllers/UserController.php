<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $roleFilter = $request->query('role');
        if ($roleFilter !== null && ! array_key_exists($roleFilter, User::ROLES)) {
            $roleFilter = null;
        }

        $users = User::with('employee')
            ->when($roleFilter, fn ($query) => $query->where('role', $roleFilter))
            ->orderBy('name')
            ->get();

        $counts = User::selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('users.index', compact('users', 'counts', 'roleFilter'));
    }

    public function create()
    {
        $employees = Employee::whereNull('user_id')->orderBy('nom')->orderBy('prenom')->get();
        $roles = User::ROLES;

        return view('users.create', compact('employees', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'employee_id' => [
                'nullable',
                Rule::exists('employees', 'id')->whereNull('user_id'),
            ],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
                'email_verified_at' => now(),
            ]);

            if (! empty($validated['employee_id'])) {
                Employee::whereKey($validated['employee_id'])->update(['user_id' => $user->id]);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        $user->load('employee');

        $employees = Employee::where(function ($query) use ($user): void {
            $query->whereNull('user_id')
                ->orWhere('user_id', $user->id);
        })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $roles = User::ROLES;

        return view('users.edit', compact('user', 'employees', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'employee_id' => [
                'nullable',
                Rule::exists('employees', 'id')->where(fn ($query) => $query
                    ->whereNull('user_id')
                    ->orWhere('user_id', $user->id)),
            ],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== User::ROLE_ADMIN) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Vous ne pouvez pas retirer votre propre rôle administrateur.']);
        }

        if (
            $user->isAdmin()
            && $validated['role'] !== User::ROLE_ADMIN
            && User::where('role', User::ROLE_ADMIN)->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Impossible de rétrograder le dernier administrateur.']);
        }

        DB::transaction(function () use ($user, $validated): void {
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            if (! empty($validated['password'])) {
                $data['password'] = $validated['password'];
            }

            $user->update($data);

            $newEmployeeId = $validated['employee_id'] ?? null;
            Employee::where('user_id', $user->id)
                ->when($newEmployeeId, fn ($query) => $query->where('id', '!=', $newEmployeeId))
                ->update(['user_id' => null]);

            if ($newEmployeeId) {
                Employee::whereKey($newEmployeeId)->update(['user_id' => $user->id]);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
