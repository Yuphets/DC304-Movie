<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::post('/movies/{movie}/favorite', [MovieController::class, 'toggleFavorite'])->name('movies.favorite');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show'); // optional
Route::get('/favorites', [MovieController::class, 'favorites'])->name('movies.favorites');
