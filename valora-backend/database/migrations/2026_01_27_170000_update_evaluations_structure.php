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
        Schema::table('evaluations', function (Blueprint $table) {
            $table->foreignId('demande_service_id')->nullable()->constrained('demande_services')->onDelete('cascade');
        });

        Schema::table('prestataires', function (Blueprint $table) {
            $table->decimal('average_rating', 3, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropForeign(['demande_service_id']);
            $table->dropColumn('demande_service_id');
        });

        Schema::table('prestataires', function (Blueprint $table) {
            $table->dropColumn('average_rating');
        });
    }
};
