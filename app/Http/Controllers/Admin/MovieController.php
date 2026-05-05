<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Genre;
use App\Models\Actor;

class MovieController extends Controller
{
    // === AKSES PUBLIK ===
    
    // Fungsi home yang hilang inilah penyebab error di gambar tadi
    public function home()
    {
        // Mengambil 6 film terbaru untuk landing page
        $movies = Movie::latest()->take(6)->get();
        return view('home', compact('movies')); 
    }

    public function allMovies()
    {
        $movies = Movie::all();
        return view('movie', compact('movies'));
    }

    // === AKSES ADMIN ===
    
    public function index()
    {
        $movies = Movie::all(); 
        return view('movies.index', compact('movies'));
    }

    public function createView()
    {
        $genres = Genre::all();
        $actors = Actor::all();
        return view('movies.create', compact('genres', 'actors'));
    }
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'release_year' => 'required|integer',
    ]);

    \App\Models\Movie::create([
        'title' => $request->title,
        'slug' => \Illuminate\Support\Str::slug($request->title),
        'release_year' => $request->release_year,
        'cover_file' => $request->file('cover_file') ? $request->file('cover_file')->store('covers', 'public') : null,
    ]);

    // 2. Simpan relasi ke tabel movie_genres_relationships (Jika ada input genre)
    if ($request->genre_id) {
        $movie->genres()->attach($request->genre_id);
    }

    return redirect()->route('movies.index')->with('success', 'Movie added successfully!');
}
}