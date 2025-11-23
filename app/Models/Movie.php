<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movie extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = ['title', 'runtime', 'release_year', 'genre_id'];

    /**
     * Get the genre that owns the movie (One-to-Many inverse relationship).
     */
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class)->withDefault(['name' => 'N/A']);
    }
}
