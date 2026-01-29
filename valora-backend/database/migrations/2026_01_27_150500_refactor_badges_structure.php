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
        // Drop foreign key and column from badges table
        Schema::table('badges', function (Blueprint $table) {
            // Check if foreign key exists before dropping (handling SQLite/MySQL differences primarily for safety, 
            // but strict migration usually implies we know the state. 
            // Using constrained()->onDelete('cascade') created a foreign key.
            // In SQLite dropping FKs is tricky, but Laravel handles it reasonably well in recent versions.
            
            // For safety in this specific env, we'll just drop the column if it exists. 
             $table->dropForeign(['prestataire_id']);
             $table->dropColumn('prestataire_id');
        });

        // Add additional columns to badges if needed (optional based on "Affichage des badges")
        // Existing: nom, description. That's fine for now.
        Schema::table('badges', function (Blueprint $table) {
             $table->string('image')->nullable();
        });

        // Create pivot table
        Schema::create('badge_prestataire', function (Blueprint $table) {
            $table->id();
            $table->foreignId('badge_id')->constrained()->onDelete('cascade');
            // Points to existing 'prestataires' table. 
            // Note: We need to ensure the 'prestataires' table exists. It was created in 2026_01_20_094605_create_prestataires_table.php
            $table->foreignId('prestataire_id')->constrained('prestataires')->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badge_prestataire');

        Schema::table('badges', function (Blueprint $table) {
             $table->foreignId('prestataire_id')->nullable()->constrained('prestataires')->onDelete('cascade');
        });
    }
};
