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
        // Creates the 'genres' table to hold movie categories.
        Schema::create('genres', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name')->unique(); // Genre name (e.g., 'Action', 'Comedy')
            $table->text('description')->nullable(); // Optional description of the genre
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('genres');
    }
};
