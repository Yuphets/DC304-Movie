<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $movies = Movie::when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%");
        })
        ->orderBy('title')
        ->get();

        return Inertia::render('Movies/Index', [
            'movies' => $movies,
            'filters' => ['search' => $search],
        ]);
    }

    public function toggleFavorite(Movie $movie)
    {
        $movie->update([
            'is_favorite' => !$movie->is_favorite,
        ]);

        return back();
    }

    // Optional: show details page
    public function show(Movie $movie)
    {
        return Inertia::render('Movies/Show', [
            'movie' => $movie,
        ]);
    }
    public function favorites()
{
    $movies = Movie::where('is_favorite', true)->orderBy('title')->get();

    return Inertia::render('Movies/Favorites', [
        'movies' => $movies,
    ]);
}
}