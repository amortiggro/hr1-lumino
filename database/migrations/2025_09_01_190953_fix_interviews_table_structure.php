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
            // Add missing columns that the Interview model expects
            $table->foreignId('application_id')->nullable()->constrained('applications');
            $table->foreignId('job_id')->nullable()->constrained('hr_jobs');
            $table->foreignId('interviewer_id')->nullable()->constrained('users');
            $table->integer('duration_minutes')->nullable();
            $table->enum('type', ['phone', 'video', 'in-person', 'panel'])->nullable();
            $table->enum('recommendation', ['hire', 'no-hire', 'maybe'])->nullable();
            $table->integer('rating')->nullable();

            // Add foreign key constraints
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('job_id')->references('id')->on('hr_jobs')->onDelete('cascade');
            $table->foreign('interviewer_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->dropForeign(['application_id', 'job_id', 'interviewer_id']);
            $table->dropColumn(['application_id', 'job_id', 'interviewer_id', 'duration_minutes', 'type', 'recommendation', 'rating']);
        });
    }
};
