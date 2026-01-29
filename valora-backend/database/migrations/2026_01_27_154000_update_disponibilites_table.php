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
        Schema::table('disponibilites', function (Blueprint $table) {
            $table->foreignId('prestataire_id')->nullable()->constrained('prestataires')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('status', ['disponible', 'indisponible', 'reserve'])->default('disponible');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disponibilites', function (Blueprint $table) {
            $table->dropForeign(['prestataire_id']);
            $table->dropColumn(['prestataire_id', 'date', 'start_time', 'end_time', 'status']);
        });
    }
};
