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
        Schema::table('onboarding_schedules', function (Blueprint $table) {
            // Add missing columns that the code expects
            if (!Schema::hasColumn('onboarding_schedules', 'employee_name')) {
                $table->string('employee_name')->after('application_id');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'duration_days')) {
                $table->integer('duration_days')->after('end_date');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'scheduled_by')) {
                $table->foreignId('scheduled_by')->after('status')->constrained('users');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'assigned_hr_staff')) {
                $table->foreignId('assigned_hr_staff')->nullable()->after('scheduled_by')->constrained('users');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'priority')) {
                $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium')->after('ai_generated');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'department')) {
                $table->string('department')->after('priority');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'position')) {
                $table->string('position')->after('department');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'onboarding_type')) {
                $table->enum('onboarding_type', ['standard', 'executive', 'remote', 'contractor'])->default('standard')->after('position');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'conflicts_resolved')) {
                $table->boolean('conflicts_resolved')->default(false)->after('notes');
            }
            if (!Schema::hasColumn('onboarding_schedules', 'completion_percentage')) {
                $table->integer('completion_percentage')->default(0)->after('conflicts_resolved');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('onboarding_schedules', function (Blueprint $table) {
            $table->dropForeign(['scheduled_by']);
            $table->dropForeign(['assigned_hr_staff']);
            $table->dropColumn([
                'employee_name',
                'duration_days',
                'scheduled_by',
                'assigned_hr_staff',
                'priority',
                'department',
                'position',
                'onboarding_type',
                'conflicts_resolved',
                'completion_percentage'
            ]);
        });
    }
};
