<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        \App\Models\User::factory(10)->create();

        // Genres
        \App\Models\Genre::factory(10)->create();

        // Movies
        \App\Models\Movie::factory(20)->create();

        // Pivot Movie-Genre
        for ($i = 0; $i < 30; $i++) {
            \App\Models\MovieGenresRelationship::factory()->create();
        }

        // User Movies (watchlist dll)
        for ($i = 0; $i < 30; $i++) {
            \App\Models\UserMovie::factory()->create();
        }
    }
}
