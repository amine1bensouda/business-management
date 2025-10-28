<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    /** @test */
    public function user_can_view_employees_list()
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        Employee::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/employees');

        $response->assertStatus(200);
        $response->assertViewIs('employees.index');
    }

    /** @test */
    public function user_can_create_employee()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employeeData = [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'hire_date' => now()->format('Y-m-d'),
            'position' => 'Developer',
            'department' => 'IT',
            'salary' => 50000,
            'employment_type' => 'full_time',
            'status' => 'active',
        ];

        $response = $this->actingAs($user)->post('/employees', $employeeData);

        $response->assertRedirect('/employees');
        $this->assertDatabaseHas('employees', [
            'email' => $employeeData['email'],
        ]);
    }

    /** @test */
    public function user_can_view_employee_details()
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->get("/employees/{$employee->id}");

        $response->assertStatus(200);
        $response->assertViewIs('employees.show');
        $response->assertViewHas('employee', $employee);
    }

    /** @test */
    public function user_can_update_employee()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create();

        $updateData = [
            'first_name' => 'Updated Name',
            'last_name' => $employee->last_name,
            'email' => $employee->email,
            'phone' => $employee->phone,
            'hire_date' => $employee->hire_date->format('Y-m-d'),
            'position' => 'Senior Developer',
            'department' => $employee->department,
            'salary' => $employee->salary,
            'employment_type' => $employee->employment_type,
            'status' => $employee->status,
        ];

        $response = $this->actingAs($user)->put("/employees/{$employee->id}", $updateData);

        $response->assertRedirect('/employees');
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'first_name' => 'Updated Name',
            'position' => 'Senior Developer',
        ]);
    }

    /** @test */
    public function user_can_change_employee_status()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create(['status' => 'active']);

        $response = $this->actingAs($user)->post("/employees/{$employee->id}/change-status", [
            'status' => 'inactive'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'status' => 'inactive',
        ]);
    }

    /** @test */
    public function user_cannot_delete_active_employee()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create(['status' => 'active']);

        $response = $this->actingAs($user)->delete("/employees/{$employee->id}");

        $response->assertRedirect();
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
        ]);
    }

    /** @test */
    public function user_can_delete_inactive_employee()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $employee = Employee::factory()->create(['status' => 'inactive']);

        $response = $this->actingAs($user)->delete("/employees/{$employee->id}");

        $response->assertRedirect('/employees');
        $this->assertDatabaseMissing('employees', [
            'id' => $employee->id,
        ]);
    }

    /** @test */
    public function employee_creation_requires_valid_data()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $response = $this->actingAs($user)->post('/employees', []);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'email', 'hire_date', 'position', 'salary', 'employment_type']);
    }

    /** @test */
    public function employee_email_must_be_unique()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $existingEmployee = Employee::factory()->create();

        $employeeData = [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $existingEmployee->email, // Same email
            'hire_date' => now()->format('Y-m-d'),
            'position' => 'Developer',
            'salary' => 50000,
            'employment_type' => 'full_time',
        ];

        $response = $this->actingAs($user)->post('/employees', $employeeData);

        $response->assertSessionHasErrors(['email']);
    }
}






