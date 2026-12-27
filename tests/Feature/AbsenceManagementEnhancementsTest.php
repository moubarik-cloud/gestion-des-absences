<?php

use App\Models\Absence;
use App\Models\AbsenceType;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('employee show page displays profile, balance and report link', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::create(['nom' => 'Informatique']);
    $shift = Shift::create(['nom' => 'Matin', 'heure_debut' => '08:00', 'heure_fin' => '16:00']);
    $employee = Employee::create([
        'matricule' => 'E100',
        'nom' => 'Hassan',
        'prenom' => 'Ali',
        'poste' => 'Développeur',
        'department_id' => $department->id,
        'shift_id' => $shift->id,
        'solde_conges_annuel' => 25,
    ]);

    $this->actingAs($admin)
        ->get(route('employees.show', $employee))
        ->assertOk()
        ->assertSee('Ali Hassan')
        ->assertSee('Informatique')
        ->assertSee('25 j');

    $this->actingAs($admin)
        ->get(route('employees.report', $employee))
        ->assertOk()
        ->assertSee('Rapport mensuel de présence');
});

test('absence overlap is blocked and proof download is scoped by role', function () {
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $empUser = User::factory()->employee()->create();
    $otherUser = User::factory()->employee()->create();

    $employee = Employee::create([
        'matricule' => 'E200',
        'nom' => 'Nour',
        'prenom' => 'Sara',
        'poste' => 'RH',
        'user_id' => $empUser->id,
    ]);
    Employee::create([
        'matricule' => 'E201',
        'nom' => 'Karim',
        'prenom' => 'Omar',
        'poste' => 'Finance',
        'user_id' => $otherUser->id,
    ]);

    $maladie = AbsenceType::create([
        'nom' => 'Maladie',
        'couleur' => 'rose',
        'justificatif_requis' => true,
        'deduit_du_solde' => false,
    ]);

    // Sans justificatif -> rejeté
    $this->actingAs($empUser)
        ->post(route('absences.store'), [
            'absence_type_id' => $maladie->id,
            'date_debut' => '2026-12-28',
            'date_fin' => '2026-12-29',
            'motif' => 'Grippe',
        ])
        ->assertSessionHasErrors('justificatif');

    // Avec justificatif -> créé + notification admin
    $this->actingAs($empUser)
        ->post(route('absences.store'), [
            'absence_type_id' => $maladie->id,
            'date_debut' => '2026-12-28',
            'date_fin' => '2026-12-29',
            'motif' => 'Grippe',
            'justificatif' => UploadedFile::fake()->create('certificat.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect(route('absences.index'));

    $absence = Absence::firstOrFail();
    expect($absence->justificatif_path)->not->toBeNull();
    expect($admin->unreadNotifications()->count())->toBe(1);

    // Chevauchement interdit
    $this->actingAs($empUser)
        ->post(route('absences.store'), [
            'date_debut' => '2026-12-29',
            'date_fin' => '2026-12-30',
            'motif' => 'Chevauchement',
        ])
        ->assertSessionHasErrors('date_debut');

    // Téléchargement autorisé pour l'employé propriétaire & l'admin, interdit pour un autre employé
    $this->actingAs($empUser)->get(route('absences.proof', $absence))->assertOk();
    $this->actingAs($admin)->get(route('absences.proof', $absence))->assertOk();
    $this->actingAs($otherUser)->get(route('absences.proof', $absence))->assertForbidden();

    // Refus avec motif -> notifie l'employé
    $this->actingAs($admin)
        ->patch(route('absences.reject', $absence), ['motif_refus' => 'Document illisible'])
        ->assertRedirect();

    expect($absence->fresh()->motif_refus)->toBe('Document illisible');
    expect($absence->fresh()->validated_by)->toBe($admin->id);
    expect($empUser->unreadNotifications()->count())->toBe(1);
});

test('attendance detects approved leaves and automatic lateness', function () {
    $manager = User::factory()->manager()->create();
    $shift = Shift::create(['nom' => 'Matin', 'heure_debut' => '08:00', 'heure_fin' => '16:00']);
    $empOnLeave = Employee::create(['matricule' => 'E300', 'nom' => 'A', 'prenom' => 'B', 'poste' => 'IT', 'shift_id' => $shift->id]);
    $empLate = Employee::create(['matricule' => 'E301', 'nom' => 'C', 'prenom' => 'D', 'poste' => 'IT', 'shift_id' => $shift->id]);

    Absence::create([
        'employee_id' => $empOnLeave->id,
        'date_debut' => '2026-12-27',
        'date_fin' => '2026-12-28',
        'motif' => 'Congé annuel',
        'statut' => 'approuve',
    ]);

    $this->actingAs($manager)
        ->get(route('attendances.index', ['date' => '2026-12-27']))
        ->assertOk()
        ->assertSee('Absence approuvée');

    $this->actingAs($manager)
        ->post(route('attendances.store'), [
            'date' => '2026-12-27',
            'attendance' => [
                $empOnLeave->id => 'en_conge',
                $empLate->id => 'present',
            ],
            'heure_arrivee' => [
                $empLate->id => '08:25',
            ],
        ])
        ->assertRedirect();

    expect(Attendance::where('employee_id', $empOnLeave->id)->value('statut'))->toBe('en_conge');
    expect(Attendance::where('employee_id', $empLate->id)->value('statut'))->toBe('retard');
});

test('admin can manage departments and absence types and export csv', function () {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();

    $this->actingAs($manager)->get(route('departments.index'))->assertForbidden();
    $this->actingAs($manager)->get(route('absence-types.index'))->assertForbidden();

    $this->actingAs($admin)
        ->post(route('departments.store'), ['nom' => 'Logistique', 'manager_id' => $manager->id])
        ->assertRedirect(route('departments.index'));

    $this->actingAs($admin)
        ->post(route('absence-types.store'), ['nom' => 'Maternité', 'couleur' => 'fuchsia', 'justificatif_requis' => '1'])
        ->assertRedirect(route('absence-types.index'));

    $this->actingAs($admin)
        ->get(route('exports.absences'))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $this->actingAs($admin)
        ->get(route('exports.attendances'))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $this->actingAs($admin)
        ->get(route('calendar.index'))
        ->assertOk()
        ->assertSee('Calendrier des absences');
});
