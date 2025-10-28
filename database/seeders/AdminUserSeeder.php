<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer l'utilisateur admin
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@entreprise.com',
            'password' => Hash::make('password'),
            'phone' => '0123456789',
            'is_active' => true,
        ]);

        // Assigner le rôle admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $admin->assignRole($adminRole);
        }

        // Créer un utilisateur manager de test
        $manager = User::create([
            'name' => 'Manager Test',
            'email' => 'manager@entreprise.com',
            'password' => Hash::make('password'),
            'phone' => '0987654321',
            'is_active' => true,
        ]);

        // Assigner le rôle manager
        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $manager->assignRole($managerRole);
        }

        // Créer un utilisateur employé de test
        $employee = User::create([
            'name' => 'Employé Test',
            'email' => 'employee@entreprise.com',
            'password' => Hash::make('password'),
            'phone' => '0555555555',
            'is_active' => true,
        ]);

        // Assigner le rôle employee
        $employeeRole = Role::where('name', 'employee')->first();
        if ($employeeRole) {
            $employee->assignRole($employeeRole);
        }

        $this->command->info('Utilisateurs de test créés avec succès !');
        $this->command->info('Admin: admin@entreprise.com / password');
        $this->command->info('Manager: manager@entreprise.com / password');
        $this->command->info('Employee: employee@entreprise.com / password');
    }
}