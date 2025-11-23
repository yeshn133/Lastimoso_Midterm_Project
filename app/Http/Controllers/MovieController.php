<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // Display a listing of the resource (Dashboard view - Required: index())
    public function index()
    {
        // Fetch all movies, eager load the related genre
        $movies = Movie::with('genre')->latest()->get();
        // Fetch all genres for the dropdown in the 'Add New Record' form
        $genres = Genre::all();
        // Statistics for cards (Required: Dynamic statistics)
        $totalMovies = Movie::count();
        $totalGenres = Genre::count();
        // Static card example (e.g., Target Movie Count)
        $targetCount = 100;

        return view('dashboard', compact('movies', 'genres', 'totalMovies', 'totalGenres', 'targetCount'));
    }

    // Store a newly created resource in storage (Required: store())
    public function store(Request $request)
    {
        // Validation (Required: Form validation)
        $validated = $request->validate([
            'title' => 'required|max:255',
            'runtime' => 'nullable|integer|min:1',
            'release_year' => 'required|integer|min:1888|max:' . date('Y'), // First movie was 1888
            'genre_id' => 'nullable|exists:genres,id', // Optional dropdown
        ]);

        Movie::create($validated);

        // Success message (Required: Success message)
        return redirect()->route('dashboard')->with('success', 'Movie added successfully!');
    }

    // Update the specified resource in storage (Required: update())
    public function update(Request $request, Movie $movie)
    {
        // Validation (Required: Validation on update)
        $validated = $request->validate([
            'title' => 'required|max:255',
            'runtime' => 'nullable|integer|min:1',
            'release_year' => 'required|integer|min:1888|max:' . date('Y'),
            'genre_id' => 'nullable|exists:genres,id',
        ]);

        $movie->update($validated);

        // Success message (Required: Success message)
        return redirect()->route('dashboard')->with('success', 'Movie updated successfully!');
    }

    // Remove the specified resource from storage (Required: destroy())
    public function destroy(Movie $movie)
    {
        $movie->delete();

        // Success message (Required: Success message)
        return redirect()->route('dashboard')->with('success', 'Movie deleted successfully!');
    }
}
