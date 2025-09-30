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
        Schema::create('requisition_to_hire', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('interview_evaluation_id')->constrained()->onDelete('cascade');
            $table->foreignId('hr_staff_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_id')->constrained()->onDelete('cascade');

            // Requisition Details
            $table->string('requisition_number')->unique();
            $table->enum('recommendation', ['hire', 'do_not_hire'])->default('hire');
            $table->text('justification')->nullable();
            $table->text('hr_notes')->nullable();
            $table->text('salary_recommendation')->nullable();
            $table->date('proposed_start_date')->nullable();

            // Admin Review
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('admin_decision', ['pending', 'approved', 'declined'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            // Status Tracking
            $table->enum('status', ['pending', 'under_review', 'approved', 'declined'])->default('pending');
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['status', 'created_at']);
            $table->index(['hr_staff_id', 'status']);
            $table->index(['reviewed_by', 'admin_decision']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_to_hire');
    }
};