<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }
        // For MySQL, modifying ENUM is done via raw statement usually or change() if doctrine/dbal is present.
        // Assuming MySQL.
        DB::statement("ALTER TABLE demande_services CHANGE COLUMN status status ENUM('envoyee', 'acceptee', 'refusee', 'terminée') NOT NULL DEFAULT 'envoyee'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         if (DB::getDriverName() === 'sqlite') {
            return;
         }
         DB::statement("ALTER TABLE demande_services CHANGE COLUMN status status ENUM('envoyee', 'acceptee', 'refusee') NOT NULL DEFAULT 'envoyee'");
    }
};
