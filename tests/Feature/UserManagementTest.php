<?php

use App\Models\Absence;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;

function makeEmployee(array $overrides = []): Employee
{
    static $counter = 1;
    $num = $counter++;

    return Employee::create(array_merge([
        'matricule' => 'MAT'.str_pad((string) $num, 3, '0', STR_PAD_LEFT),
        'nom' => 'Nom'.$num,
        'prenom' => 'Prenom'.$num,
        'poste' => 'IT',
        'email' => "emp{$num}@example.com",
    ], $overrides));
}

test('admin can list, create, update, link and delete users', function () {
    $admin = User::factory()->admin()->create();
    $employee = makeEmployee();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee($admin->email);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Nouveau Manager',
            'email' => 'new.manager@example.com',
            'role' => User::ROLE_MANAGER,
            'employee_id' => $employee->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('users.index'));

    $created = User::where('email', 'new.manager@example.com')->firstOrFail();
    expect($created->role)->toBe(User::ROLE_MANAGER);
    expect($employee->fresh()->user_id)->toBe($created->id);

    $this->actingAs($admin)
        ->put(route('users.update', $created), [
            'name' => 'Manager Renomme',
            'email' => 'new.manager@example.com',
            'role' => User::ROLE_EMPLOYEE,
            'employee_id' => '',
        ])
        ->assertRedirect(route('users.index'));

    expect($created->fresh()->name)->toBe('Manager Renomme');
    expect($created->fresh()->role)->toBe(User::ROLE_EMPLOYEE);
    expect($employee->fresh()->user_id)->toBeNull();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $created))
        ->assertRedirect(route('users.index'));

    expect(User::whereKey($created->id)->exists())->toBeFalse();
});

test('admin cannot delete or demote themselves', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $admin))
        ->assertSessionHas('error');

    expect(User::whereKey($admin->id)->exists())->toBeTrue();

    $this->actingAs($admin)
        ->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_EMPLOYEE,
        ])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('manager can manage team routes but cannot manage users', function () {
    $manager = User::factory()->manager()->create();
    $shift = Shift::create([
        'nom' => 'Matin',
        'heure_debut' => '08:00',
        'heure_fin' => '16:00',
    ]);
    $employee = makeEmployee(['shift_id' => $shift->id]);
    $absence = Absence::create([
        'employee_id' => $employee->id,
        'date_debut' => '2026-12-27',
        'date_fin' => '2026-12-28',
        'motif' => 'Congé',
        'statut' => 'en_attente',
    ]);

    $this->actingAs($manager)->get(route('users.index'))->assertForbidden();
    $this->actingAs($manager)->get(route('employees.index'))->assertOk();
    $this->actingAs($manager)->get(route('shifts.index'))->assertOk();
    $this->actingAs($manager)->get(route('attendances.index'))->assertOk();
    $this->actingAs($manager)->patch(route('absences.approve', $absence))->assertRedirect();

    expect($absence->fresh()->statut)->toBe('approuve');
});

test('employee is restricted to own dashboard and pending absences', function () {
    $user = User::factory()->employee()->create();
    $ownEmployee = makeEmployee(['user_id' => $user->id]);
    $otherEmployee = makeEmployee();

    $ownPending = Absence::create([
        'employee_id' => $ownEmployee->id,
        'date_debut' => '2026-12-27',
        'date_fin' => '2026-12-27',
        'motif' => 'Rendez-vous',
        'statut' => 'en_attente',
    ]);

    $otherAbsence = Absence::create([
        'employee_id' => $otherEmployee->id,
        'date_debut' => '2026-12-27',
        'date_fin' => '2026-12-28',
        'motif' => 'Autre motif',
        'statut' => 'en_attente',
    ]);

    $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    $this->actingAs($user)->get(route('employees.index'))->assertForbidden();
    $this->actingAs($user)->get(route('shifts.index'))->assertForbidden();
    $this->actingAs($user)->get(route('attendances.index'))->assertForbidden();
    $this->actingAs($user)->patch(route('absences.approve', $ownPending))->assertForbidden();
    $this->actingAs($user)->get(route('absences.edit', $otherAbsence))->assertForbidden();
    $this->actingAs($user)->delete(route('absences.destroy', $otherAbsence))->assertForbidden();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Mon espace employé');

    $this->actingAs($user)
        ->get(route('absences.index'))
        ->assertOk()
        ->assertSee('Rendez-vous')
        ->assertDontSee('Autre motif');

    // Tentative de forcer un autre employé ou un statut approuvé ignorée
    $this->actingAs($user)
        ->put(route('absences.update', $ownPending), [
            'employee_id' => $otherEmployee->id,
            'date_debut' => '2026-12-27',
            'date_fin' => '2026-12-29',
            'motif' => 'Rendez-vous modifié',
            'statut' => 'approuve',
        ])
        ->assertRedirect(route('absences.index'));

    $ownPending->refresh();
    expect($ownPending->employee_id)->toBe($ownEmployee->id);
    expect($ownPending->statut)->toBe('en_attente');
    expect($ownPending->motif)->toBe('Rendez-vous modifié');
});

test('self registered user receives employe role by default', function () {
    $this->post('/register', [
        'name' => 'Nouveau Inscrit',
        'email' => 'inscrit@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('dashboard', absolute: false));

    $user = User::where('email', 'inscrit@example.com')->firstOrFail();
    expect($user->role)->toBe(User::ROLE_EMPLOYEE);
});
