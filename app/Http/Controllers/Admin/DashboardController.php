<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Genre;
use App\Models\Actor;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah total data untuk ditampilkan di kotak ringkasan
        $totalMovies = Movie::count();
        $totalGenres = Genre::count();
        $totalActors = Actor::count();
        $totalUsers  = User::count();

        return view('admin.dashboard', compact('totalMovies', 'totalGenres', 'totalActors', 'totalUsers'));
    }
}