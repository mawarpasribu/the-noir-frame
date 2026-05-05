<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\ActorController; 
use App\Http\Controllers\Admin\GenreController;
Route::get('/', [MovieController::class, 'home'])->name('home');

Route::prefix('admin')->group(function () {
    Route::resource('genres', GenreController::class);
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); 
    })->name('admin.dashboard');

    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/create', [MovieController::class, 'createView'])->name('movies.create');
    
    Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
    Route::get('/actors', [ActorController::class, 'index'])->name('actors.index');
    Route::get('/actors/create', [ActorController::class, 'create'])->name('actors.create');
    Route::post('/actors', [ActorController::class, 'store'])->name('actors.store');
    
    Route::get('/users', function () { return "Halaman User"; })->name('admin.users');
    Route::get('/settings', function () { return "Halaman Setting"; })->name('admin.settings');
});