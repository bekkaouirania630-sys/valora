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
      Schema::create('service_requests', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id'); // utilisateur qui crée la demande
    $table->string('title')->nullable(); // titre du service
    $table->text('description')->nullable(); // description détaillée
    $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending'); // statut
    $table->timestamps();

    // clé étrangère si tu as une table users
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
