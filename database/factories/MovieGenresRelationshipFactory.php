<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MovieGenresRelationshipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'movie_id' => \App\Models\Movie::inRandomOrder()->first()->id ?? 1,
            'genre_id' => \App\Models\Genre::inRandomOrder()->first()->id ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}