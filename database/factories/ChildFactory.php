<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Child> */
class ChildFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->firstName(),
            'sex' => fake()->randomElement(['male', 'female']),
            'birth_date' => now()->subMonths(fake()->numberBetween(1, 48))->toDateString(),
        ];
    }
}
