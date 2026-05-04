<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovieGenresRelationship extends Model
{
    /** @use HasFactory<\Database\Factories\MovieGenresRelationshipFactory> */
    use HasFactory;

    protected $table = 'movie_genres_relationships';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'movie_id',
        'genre_id',
    ];
}
