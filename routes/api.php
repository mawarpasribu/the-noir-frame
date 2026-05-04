<?php

use App\Http\Controllers\GenreController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserMovieController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/users', [UserController::class, 'register']);
Route::post('/users/login', [UserController::class, 'login']);

Route::get('/movies', [App\Http\Controllers\MovieController::class, 'index']);

Route::middleware(AuthMiddleware::class)->group(function () {
    Route::prefix('genres')->group(function () {
        Route::get('/', [GenreController::class, 'index']);
        Route::post('/', [GenreController::class, 'create']);
        Route::put('/{genre}', [GenreController::class, 'update']);
        Route::delete('/{genre}', [GenreController::class, 'delete']);
    });

    Route::prefix('movies')->group(function () {
        Route::post('/', [MovieController::class, 'create']);
        Route::put('/{slug}', [MovieController::class, 'update']);
        Route::delete('/{slug}', [MovieController::class, 'delete']);
    });

    Route::prefix('user-movies')->group(function () {
        Route::get('/', [UserMovieController::class, 'all']);
        Route::post('/', [UserMovieController::class, 'create']);
        Route::put('/{id}', [UserMovieController::class, 'update']);
        Route::delete('/{id}', [UserMovieController::class, 'delete']);
    });
});