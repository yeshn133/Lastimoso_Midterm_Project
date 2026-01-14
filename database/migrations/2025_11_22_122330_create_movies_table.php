<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Creates the 'movies' table to hold primary records.
        Schema::create('movies', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Movie Title
            $table->integer('runtime')->nullable(); // Runtime in minutes
            $table->year('release_year'); // The year the movie was released
            $table->string('photo')->nullable();

            // Foreign key column
            $table->foreignId('genre_id')
                  ->nullable() // Meets the nullable foreign key requirement
                  ->constrained('genres') // Links to the 'genres' table
                  ->onDelete('set null'); // Meets the onDelete('set null') requirement

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
