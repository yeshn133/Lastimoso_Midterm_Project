<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genre extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = ['name', 'description'];

    /**
     * Get the movies for the genre (One-to-Many relationship).
     */
    public function movies(): HasMany
    {
        return $this->hasMany(Movie::class);
    }
}
