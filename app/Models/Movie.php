<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /** @use HasFactory<\Database\Factories\MovieFactory> */
    use HasFactory;

    protected $table = 'movies';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'title',
        'slug',
        'release_year',
        'cover_file',
    ];
    
    public function genres()
    {
        return $this->belongsToMany(
            Genre::class,
            'movie_genres_relationships',
            'movie_id',
            'genre_id'
        );
    }
}
