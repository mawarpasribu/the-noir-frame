<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username' => $this->faker->unique()->userName(),
            'password' => Hash::make('password'),
            'name' => $this->faker->name(),
            'role' => $this->faker->randomElement(['admin', 'user']),
            'token' => Str::random(60),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}