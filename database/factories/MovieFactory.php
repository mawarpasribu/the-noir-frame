<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MovieFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'release_year' => $this->faker->numberBetween(1990, 2025),
            'cover_file' => 'covers/default.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
