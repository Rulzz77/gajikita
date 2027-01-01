<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return ['employee_code' => fake()->unique()->bothify('EMP-###'), 'full_name' => fake()->name(), 'department' => fake()->randomElement(['IT', 'Finance', 'HR']), 'position' => fake()->jobTitle(), 'basic_salary' => fake()->numberBetween(4500000, 10000000), 'position_allowance' => fake()->numberBetween(0, 1000000), 'transport_allowance' => 300000, 'is_active' => true];
    }
}
