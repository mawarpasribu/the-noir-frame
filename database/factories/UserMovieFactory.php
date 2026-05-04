<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserMovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::inRandomOrder()->first()->id ?? 1,
            'movie_id' => \App\Models\Movie::inRandomOrder()->first()->id ?? 1,
            'status' => $this->faker->randomElement([
                'watching',
                'completed',
                'planned'
            ]),
            'rating' => $this->faker->optional()->numberBetween(1, 10),
            'review' => $this->faker->optional()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}