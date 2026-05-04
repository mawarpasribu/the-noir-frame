<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie; // Pastikan model Movie sudah ada

class MovieController extends Controller
{
    // Fungsi untuk halaman Home publik
    public function home()
    {
        return view('home'); 
    }

    // Fungsi untuk halaman daftar Movie publik
    public function allMovies()
    {
        return view('movie');
    }

    // Fungsi untuk detail movie
    public function show($slug)
    {
        return view('movies-spesifik');
    }

    // Fungsi untuk halaman daftar movie di ADMIN
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movies.index',compact('movies'));
    }

    // Tambahkan fungsi createView, editView, dll sesuai rute web.php Anda
    
    public function createView()
    {
        $genres = \App\Models\Genre::all();
        return view('admin.movies.create');
    }
}