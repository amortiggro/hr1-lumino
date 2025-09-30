<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            // Make candidate_id nullable to fix the database constraint issue
            $table->unsignedBigInteger('candidate_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            // Revert candidate_id to not nullable
            $table->unsignedBigInteger('candidate_id')->nullable(false)->change();
        });
    }
};
