<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer des employés de test
        $employees = [
            [
                'first_name' => 'Jean',
                'last_name' => 'Dupont',
                'email' => 'jean.dupont@entreprise.com',
                'phone' => '01 23 45 67 89',
                'position' => 'Livreur',
                'hire_date' => now()->subMonths(12),
                'salary' => 2500.00,
            ],
            [
                'first_name' => 'Marie',
                'last_name' => 'Martin',
                'email' => 'marie.martin@entreprise.com',
                'phone' => '01 98 76 54 32',
                'position' => 'Responsable logistique',
                'hire_date' => now()->subMonths(24),
                'salary' => 3500.00,
            ],
            [
                'first_name' => 'Pierre',
                'last_name' => 'Durand',
                'email' => 'pierre.durand@entreprise.com',
                'phone' => '01 11 22 33 44',
                'position' => 'Chauffeur',
                'hire_date' => now()->subMonths(6),
                'salary' => 2800.00,
            ],
            [
                'first_name' => 'Sophie',
                'last_name' => 'Leroy',
                'email' => 'sophie.leroy@entreprise.com',
                'phone' => '01 55 66 77 88',
                'position' => 'Gestionnaire stock',
                'hire_date' => now()->subMonths(18),
                'salary' => 3200.00,
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::firstOrCreate(
                ['email' => $employeeData['email']],
                $employeeData
            );
        }

        $this->command->info('Employés de test créés avec succès !');
    }
}
