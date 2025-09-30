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
            // Modify existing status column to include new workflow statuses
            $table->enum('status', [
                'application_submitted',
                'under_review',
                'interview_scheduled',
                'interview_completed',
                'under_review_hr',
                'requisition_submitted',
                'under_review_admin',
                'hired',
                'not_hired',
                'withdrawn',
                // Keep existing statuses for backward compatibility
                'pending',
                'screening',
                'interview',
                'approved',
                'denied',
                'pre_boarding',
                'orientation',
                'probation',
                'completed',
                'shortlisted',
                'rejected',
                'interviewed',
                'offered'
            ])->default('application_submitted')->change();

            // Add status history tracking
            $table->json('status_history')->nullable();

            // Add timestamps for key status changes
            $table->timestamp('interview_scheduled_at')->nullable();
            $table->timestamp('interview_completed_at')->nullable();
            $table->timestamp('requisition_submitted_at')->nullable();
            $table->timestamp('final_decision_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Revert status column to original values
            $table->enum('status', ['pending', 'screening', 'interview', 'approved', 'denied', 'pre_boarding', 'orientation', 'probation', 'completed'])->default('pending')->change();

            // Remove added columns
            $table->dropColumn([
                'status_history',
                'interview_scheduled_at',
                'interview_completed_at',
                'requisition_submitted_at',
                'final_decision_at'
            ]);
        });
    }
};