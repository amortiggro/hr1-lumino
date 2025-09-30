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
        Schema::table('screening_results', function (Blueprint $table) {
            $table->integer('communication_rating')->nullable()->after('experience_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screening_results', function (Blueprint $table) {
            $table->dropColumn('communication_rating');
        });
    }
};
