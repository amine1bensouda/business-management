<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SalaryTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    /** @test */
    public function user_can_view_salaries_list()
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        Salary::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/salaries');

        $response->assertStatus(200);
        $response->assertViewIs('salaries.index');
    }

    /** @test */
    public function user_can_create_salary()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create();

        $salaryData = [
            'employee_id' => $employee->id,
            'amount' => 3000.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'reference' => 'REF123',
            'notes' => 'Monthly salary payment',
        ];

        $response = $this->actingAs($user)->post('/salaries', $salaryData);

        $response->assertRedirect('/salaries');
        $this->assertDatabaseHas('salaries', [
            'employee_id' => $employee->id,
            'amount' => 3000.00,
        ]);
    }

    /** @test */
    public function user_can_view_salary_details()
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $salary = Salary::factory()->create();

        $response = $this->actingAs($user)->get("/salaries/{$salary->id}");

        $response->assertStatus(200);
        $response->assertViewIs('salaries.show');
        $response->assertViewHas('salary', $salary);
    }

    /** @test */
    public function user_can_update_salary()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $salary = Salary::factory()->create();

        $updateData = [
            'employee_id' => $salary->employee_id,
            'amount' => 3500.00,
            'payment_date' => $salary->payment_date->format('Y-m-d'),
            'payment_method' => 'cash',
            'reference' => 'REF456',
            'notes' => 'Updated salary payment',
        ];

        $response = $this->actingAs($user)->put("/salaries/{$salary->id}", $updateData);

        $response->assertRedirect('/salaries');
        $this->assertDatabaseHas('salaries', [
            'id' => $salary->id,
            'amount' => 3500.00,
            'payment_method' => 'cash',
        ]);
    }

    /** @test */
    public function user_can_delete_salary()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $salary = Salary::factory()->create();

        $response = $this->actingAs($user)->delete("/salaries/{$salary->id}");

        $response->assertRedirect('/salaries');
        $this->assertDatabaseMissing('salaries', [
            'id' => $salary->id,
        ]);
    }

    /** @test */
    public function salary_creation_requires_valid_data()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $response = $this->actingAs($user)->post('/salaries', []);

        $response->assertSessionHasErrors(['employee_id', 'amount', 'payment_date', 'payment_method']);
    }

    /** @test */
    public function salary_amount_must_be_positive()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create();

        $salaryData = [
            'employee_id' => $employee->id,
            'amount' => -100, // Negative amount
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ];

        $response = $this->actingAs($user)->post('/salaries', $salaryData);

        $response->assertSessionHasErrors(['amount']);
    }

    /** @test */
    public function salary_employee_must_exist()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $salaryData = [
            'employee_id' => 999, // Non-existent employee
            'amount' => 3000.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ];

        $response = $this->actingAs($user)->post('/salaries', $salaryData);

        $response->assertSessionHasErrors(['employee_id']);
    }

    /** @test */
    public function salary_payment_method_must_be_valid()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create();

        $salaryData = [
            'employee_id' => $employee->id,
            'amount' => 3000.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'invalid_method',
        ];

        $response = $this->actingAs($user)->post('/salaries', $salaryData);

        $response->assertSessionHasErrors(['payment_method']);
    }
}






