<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('offre_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestataire_id')->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('description');
            $table->enum('status', ['ouverte','en_cours','cloturee'])->default('ouverte');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('offre_services');
    }
};
