<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = ['Action', 'Horror', 'Drama', 'Comedy', 'Sci-Fi','animasi'];
    foreach ($genres as $g) {
        \App\Models\Genre::create([
            'name' => $g,
            'slug' => \Illuminate\Support\Str::slug($g)
        ]);
        
    }
    
}    
}