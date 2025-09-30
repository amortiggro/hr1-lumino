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
            // Make interview_round_id nullable to fix the database constraint issue
            $table->unsignedBigInteger('interview_round_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            // Revert interview_round_id to not nullable
            $table->unsignedBigInteger('interview_round_id')->nullable(false)->change();
        });
    }
};
