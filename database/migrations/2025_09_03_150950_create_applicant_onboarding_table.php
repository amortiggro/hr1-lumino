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
        Schema::table('applicant_onboarding', function (Blueprint $table) {
            // Add missing fields if they don't exist
            if (!Schema::hasColumn('applicant_onboarding', 'onboarding_schedule_id')) {
                $table->foreignId('onboarding_schedule_id')->nullable()->after('applicant_id')->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('applicant_onboarding', 'documents')) {
                $table->json('documents')->nullable()->after('contract_signed_at');
            }
            if (!Schema::hasColumn('applicant_onboarding', 'start_date')) {
                $table->date('start_date')->nullable()->after('documents');
            }
            if (!Schema::hasColumn('applicant_onboarding', 'completion_date')) {
                $table->date('completion_date')->nullable()->after('start_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicant_onboarding', function (Blueprint $table) {
            $table->dropForeign(['onboarding_schedule_id']);
            $table->dropColumn(['onboarding_schedule_id', 'documents', 'start_date', 'completion_date']);
        });
    }
};
