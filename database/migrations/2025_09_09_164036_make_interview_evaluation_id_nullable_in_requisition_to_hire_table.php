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
        Schema::table('requisition_to_hire', function (Blueprint $table) {
            // Make interview_evaluation_id nullable since we're using InterviewFeedback instead
            $table->foreignId('interview_evaluation_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requisition_to_hire', function (Blueprint $table) {
            // Revert back to not nullable
            $table->foreignId('interview_evaluation_id')->nullable(false)->change();
        });
    }
};