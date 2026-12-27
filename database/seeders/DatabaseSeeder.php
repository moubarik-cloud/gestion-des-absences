<?php

namespace Database\Seeders;

use App\Models\AbsenceType;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrateur',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager RH',
                'password' => 'password',
                'role' => User::ROLE_MANAGER,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'employe@example.com'],
            [
                'name' => 'Employé Demo',
                'password' => 'password',
                'role' => User::ROLE_EMPLOYEE,
                'email_verified_at' => now(),
            ]
        );

        foreach ([
            ['nom' => 'Congé payé', 'couleur' => 'emerald', 'justificatif_requis' => false, 'deduit_du_solde' => true],
            ['nom' => 'Maladie', 'couleur' => 'rose', 'justificatif_requis' => true, 'deduit_du_solde' => false],
            ['nom' => 'Sans solde', 'couleur' => 'amber', 'justificatif_requis' => false, 'deduit_du_solde' => false],
            ['nom' => 'Événement familial', 'couleur' => 'sky', 'justificatif_requis' => true, 'deduit_du_solde' => false],
            ['nom' => 'Formation / Mission', 'couleur' => 'indigo', 'justificatif_requis' => false, 'deduit_du_solde' => false],
        ] as $type) {
            AbsenceType::updateOrCreate(['nom' => $type['nom']], $type);
        }

        foreach ([
            ['nom' => 'Informatique', 'description' => 'Développement, support et infrastructure'],
            ['nom' => 'Ressources Humaines', 'description' => 'Recrutement, paie et suivi du personnel'],
            ['nom' => 'Finance', 'description' => 'Comptabilité et contrôle de gestion'],
            ['nom' => 'Opérations', 'description' => 'Logistique et gestion quotidienne'],
        ] as $dept) {
            Department::updateOrCreate(
                ['nom' => $dept['nom']],
                ['description' => $dept['description'], 'manager_id' => $manager->id]
            );
        }
    }
}
