<?php

namespace Database\Seeders;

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

        User::updateOrCreate(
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
    }
}
