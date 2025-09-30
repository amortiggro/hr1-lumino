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
        Schema::table('applications', function (Blueprint $table) {
            // Add missing columns that the models expect
            $table->foreignId('applicant_id')->nullable()->constrained('users');
            $table->datetime('applied_at')->nullable();
            $table->datetime('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->text('notes')->nullable();
            $table->integer('experience_years')->nullable();
            $table->decimal('current_salary', 10, 2)->nullable();
            $table->decimal('expected_salary', 10, 2)->nullable();
            $table->date('availability_date')->nullable();

            // Add foreign key constraint to job_id if it doesn't exist
            $table->foreign('job_id')->references('id')->on('hr_jobs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['job_id', 'applicant_id', 'reviewed_by']);
            $table->dropColumn(['applicant_id', 'applied_at', 'reviewed_at', 'reviewed_by', 'notes', 'experience_years', 'current_salary', 'expected_salary', 'availability_date']);
        });
    }
};
