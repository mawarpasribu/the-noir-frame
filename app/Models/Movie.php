<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $table = 'movies';
    protected $fillable = [
        'title',
        'slug',
        'release_year',
        'cover_file',
    ];
    
    // Relasi ke Genre (Jika satu film bisa banyak genre)
    public function genres()
    {
        return $this->belongsToMany(
            Genre::class,
            'movie_genres_relationships',
            'movie_id',
            'genre_id'
        );
    }

    // Relasi ke Actor (Opsional, jika kamu ingin menampilkan nama aktor di detail film)
    public function actor()
    {
        return $this->belongsTo(Actor::class, 'actor_id');
    }
}