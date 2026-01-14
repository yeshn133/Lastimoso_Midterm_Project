<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class MovieController extends Controller
{
    // Display a listing of the resource (Dashboard view - Required: index())
    public function index(Request $request)
    {
        // 1. Start the query
        $query = Movie::with('genre');

        // 2. Apply Search Filter
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            
            $query->where(function($q) use ($searchTerm) {
                // Added '%' wildcards for partial matching
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('runtime', 'like', "%{$searchTerm}%")
                  ->orWhere('release_year', 'like', "%{$searchTerm}%");
            });
        }

        // 3. Apply Genre Filter
        // Fixed mismatch: assuming your select input is named 'genre_id'
        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        // 4. EXECUTE THE QUERY
        // Use '$query' here instead of 'Movie::...' so the filters apply
        $movies = $query->latest()->get(); 

        // 5. Statistics & Dropdowns
        $genres = Genre::all();
        $totalMovies = Movie::count(); // Note: This counts ALL movies, not filtered ones
        $totalGenres = Genre::count();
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
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('movie-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        Movie::create($validated);

        // Success message (Required: Success message)
        return redirect()->route('dashboard')->with('success', 'Movie added successfully!');
    }

    // Update the specified resource in storage (Required: update())
// Update the specified resource in storage
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'runtime' => 'nullable|integer|min:1',
            'release_year' => 'required|integer|min:1888|max:' . date('Y'),
            'genre_id' => 'nullable|exists:genres,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // FIX STARTS HERE
        if ($request->hasFile('photo')) {
            // 1. Delete the old photo if it exists
            if ($movie->photo) {
                Storage::disk('public')->delete($movie->photo);
            }
            
            // 2. Store the NEW photo
            $photoPath = $request->file('photo')->store('movie-photos', 'public');
            
            // 3. Add new path to validated array
            $validated['photo'] = $photoPath;
        }
        // FIX ENDS HERE

        $movie->update($validated);

        return redirect()->route('dashboard')->with('success', 'Movie updated successfully!');
    }

    // Remove the specified resource from storage (Required: destroy())
    public function destroy(Movie $movie)
    {
        $movie->delete();
        // Success message (Required: Success message)
        return redirect()->route('dashboard')->with('success', 'Movie successfully move to trash.');
    }

    public function trash()
    {
        $movies = Movie::onlyTrashed()->with('genre')->latest('deleted_at')->get();
        $genres = Genre::all();

        return view('trash', compact('movies', 'genres'));
    }

    public function restore($id)
    {
        $movie = Movie::withTrashed()->findOrFail($id);
        $movie->restore();

        return redirect()->route('movies.trash')->with('success', 'Movie restored successfully.');
    }

    public function forceDelete($id)
    {
        $movie = Movie::withTrashed()->findOrFail($id);

        if ($movie->photo) {
            Storage::disk('public')->delete($movie->photo);
        }

        $movie->forceDelete();

        return redirect()->route('movies.trash')->with('success', 'Movie permanently deleted.');
    }

// Add this at the top of your controller if not already there
    // use Dompdf\Dompdf;

    public function export(Request $request)
    {
        // 1. Start Query (Same as index method)
        $query = Movie::with('genre');

        // 2. Apply Search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('runtime', 'like', "%{$searchTerm}%")
                  ->orWhere('release_year', 'like', "%{$searchTerm}%");
            });
        }

        // 3. Apply Genre Filter
        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        // 4. Get Data
        $movies = $query->latest()->get();

        $filename = 'movies_export_' . date('Y-m-d_His') . '.pdf';

        // 5. Build HTML
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Movies Export</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    background-color: #f5f5f5;
                }
                .container {
                    max-width: 1200px;
                    margin: 0 auto;
                    background-color: white;
                    padding: 30px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                h1 {
                    color: #333;
                    text-align: center;
                    margin-bottom: 10px;
                }
                .export-info {
                    text-align: center;
                    color: #666;
                    margin-bottom: 30px;
                    font-size: 14px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                th {
                    background-color: #4472C4;
                    color: white;
                    padding: 12px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #2e5c9a;
                }
                td {
                    padding: 10px 12px;
                    border: 1px solid #ddd;
                }
                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                tr:hover {
                    background-color: #f0f0f0;
                }
                .footer {
                    margin-top: 20px;
                    padding: 15px;
                    background-color: #f0f0f0;
                    border-radius: 5px;
                    text-align: center;
                    font-weight: bold;
                    color: #333;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Movies Export Report</h1>
                <div class="export-info">
                    Exported on: ' . date('F d, Y \a\t h:i A') . '<br>
                    Total Records: ' . $movies->count() . '
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%">No.</th>
                            <th style="width: 35%">Title</th>
                            <th style="width: 15%">Runtime</th>
                            <th style="width: 15%">Year</th>
                            <th style="width: 15%">Genre</th>
                            <th style="width: 15%">Added Date</th>
                        </tr>
                    </thead>
                    <tbody>';

                $number = 1;
                foreach ($movies as $movie) {
                    $html .= '<tr>
                    <td>' . $number++ . '</td>
                    <td>' . htmlspecialchars($movie->title) . '</td>
                    <td>' . ($movie->runtime ? htmlspecialchars($movie->runtime) . ' min' : 'N/A') . '</td>
                    <td>' . htmlspecialchars($movie->release_year) . '</td>
                    <td>' . htmlspecialchars($movie->genre ? $movie->genre->name : 'No Genre') . '</td>
                    <td>' . $movie->created_at->format('Y-m-d') . '</td>
                </tr>';
                }

                $html .= '</tbody>
                </table>

                <div class="footer">
                    Total Movies: ' . $movies->count() . '
                </div>
            </div>
        </body>
        </html>';

        // 6. Render PDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // Landscape is better for wide tables
        $dompdf->render();

        return $dompdf->stream($filename, ['Attachment' => true]);
    }

}
