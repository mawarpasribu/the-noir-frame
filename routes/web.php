<?php

use Illuminate\Support\Facades\Route;
// Arahkan ke folder Admin karena file di luar sudah dihapus
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\ActorController;
use App\Http\Controllers\GenreController;

/*
|--------------------------------------------------------------------------
| 1. RUTE HALAMAN PUBLIK (Pengunjung)
|--------------------------------------------------------------------------
*/
Route::get('/', [MovieController::class, 'home'])->name('home'); 
Route::get('/movie', [MovieController::class, 'index'])->name('movie.index');
Route::get('/actor', [ActorController::class, 'index'])->name('actor.index');
Route::get('/movie/{slug}', [MovieController::class, 'show'])->name('movie.spesifik');

/*
|--------------------------------------------------------------------------
| 2. RUTE ADMIN PANEL (Management Data)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Movie Management
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/create', [MovieController::class, 'createView'])->name('movies.create');
    Route::post('/movies', [MovieController::class, 'create'])->name('movies.store');
    Route::get('/movies/{slug}/edit', [MovieController::class, 'editView'])->name('movies.edit');
    Route::put('/movies/{slug}', [MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{slug}', [MovieController::class, 'delete'])->name('movies.destroy');

    // Actor Management (Sesuai Wireframe "Manage Actors Data")
    Route::get('/actors', [ActorController::class, 'index'])->name('actors.index');
    Route::get('/actors/create', [ActorController::class, 'create'])->name('actors.create');
    Route::post('/actors', [ActorController::class, 'store'])->name('actors.store');
    Route::get('/actors/{id}/edit', [ActorController::class, 'edit'])->name('actors.edit');
    Route::put('/actors/{id}', [ActorController::class, 'update'])->name('actors.update');
    Route::delete('/actors/{id}', [ActorController::class, 'destroy'])->name('actors.destroy');

    // Genre Management
    Route::get('/genres', [GenreController::class, 'index'])->name('genres.index');
    Route::post('/genres', [GenreController::class, 'store'])->name('genres.store');
    Route::delete('/genres/{id}', [GenreController::class, 'destroy'])->name('genres.destroy');
});