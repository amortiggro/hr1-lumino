<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, change to VARCHAR to handle invalid data
        DB::statement("ALTER TABLE interviews MODIFY COLUMN interview_number VARCHAR(255) NULL");

        // Clean up invalid data
        DB::statement("UPDATE interviews SET interview_number = NULL WHERE interview_number NOT REGEXP '^[0-9]+$'");

        // Then change back to INT nullable
        DB::statement("ALTER TABLE interviews MODIFY COLUMN interview_number INT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->integer('interview_number')->nullable(false)->change();
        });
    }
};
