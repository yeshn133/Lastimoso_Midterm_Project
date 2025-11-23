<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    // Display a listing of the resource (Required: index())
    public function index()
    {
        // Load all genres and eager load the count of related movies
        $genres = Genre::withCount('movies')->get();
        return view('genres', compact('genres'));
    }

    // Store a newly created resource in storage (Required: store())
    public function store(Request $request)
    {
        // Validation (Required: Form validation)
        $validated = $request->validate([
            'name' => 'required|unique:genres|max:255',
            'description' => 'nullable|max:1000',
        ]);

        Genre::create($validated);

        // Success message (Required: Success message)
        return redirect()->route('genres')->with('success', 'Genre created successfully!');
    }

    // Update the specified resource in storage (Required: update())
    public function update(Request $request, Genre $genre)
    {
        // Validation (Required: Validation on update)
        $validated = $request->validate([
            'name' => 'required|unique:genres,name,' . $genre->id . '|max:255',
            'description' => 'nullable|max:1000',
        ]);

        $genre->update($validated);

        // Success message (Required: Success message)
        return redirect()->route('genres')->with('success', 'Genre updated successfully!');
    }

    // Remove the specified resource from storage (Required: destroy())
    public function destroy(Genre $genre)
    {
        // Due to `onDelete('set null')` in the migration,
        // movies associated with this genre will have their genre_id set to null.
        $genre->delete();

        // Success message (Required: Success message)
        return redirect()->route('genres')->with('success', 'Genre deleted successfully and related movies updated.');
    }
}
