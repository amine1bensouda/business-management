<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'birth_date' => $this->faker->dateTimeBetween('-65 years', '-18 years'),
            'hire_date' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'position' => $this->faker->randomElement([
                'Developer', 'Manager', 'Designer', 'Analyst', 'Consultant',
                'Sales Representative', 'Marketing Specialist', 'HR Manager'
            ]),
            'department' => $this->faker->randomElement([
                'IT', 'Sales', 'Marketing', 'HR', 'Finance', 'Operations'
            ]),
            'salary' => $this->faker->numberBetween(25000, 100000),
            'employment_type' => $this->faker->randomElement([
                'full_time', 'part_time', 'contract', 'intern'
            ]),
            'status' => $this->faker->randomElement([
                'active', 'inactive', 'terminated'
            ]),
            'address' => $this->faker->address,
            'social_security_number' => $this->faker->numerify('###-##-####'),
        ];
    }

    public function active()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
            ];
        });
    }

    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'inactive',
            ];
        });
    }

    public function terminated()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'terminated',
            ];
        });
    }

    public function fullTime()
    {
        return $this->state(function (array $attributes) {
            return [
                'employment_type' => 'full_time',
            ];
        });
    }

    public function partTime()
    {
        return $this->state(function (array $attributes) {
            return [
                'employment_type' => 'part_time',
            ];
        });
    }
}






