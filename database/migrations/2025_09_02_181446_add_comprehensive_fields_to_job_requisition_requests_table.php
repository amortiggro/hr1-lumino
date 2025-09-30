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
        Schema::table('job_requisition_requests', function (Blueprint $table) {
            // Basic Information
            $table->string('location')->nullable()->after('department');
            $table->integer('number_of_positions')->default(1)->after('location');

            // Salary Information
            $table->decimal('salary_min', 10, 2)->nullable()->after('budget_range');
            $table->decimal('salary_max', 10, 2)->nullable()->after('salary_min');

            // Job Details
            $table->date('deadline')->nullable()->after('salary_max');
            $table->text('job_description')->nullable()->after('deadline');
            $table->text('skills_required')->nullable()->after('preferred_qualifications');

            // Additional Information
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'lead', 'manager'])->nullable()->after('skills_required');
            $table->tinyInteger('remote_allowed')->default(0)->comment('0=No, 1=Yes, 2=Hybrid')->after('experience_level');
            $table->text('benefits')->nullable()->after('remote_allowed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_requisition_requests', function (Blueprint $table) {
            $table->dropColumn([
                'location',
                'number_of_positions',
                'salary_min',
                'salary_max',
                'deadline',
                'job_description',
                'skills_required',
                'experience_level',
                'remote_allowed',
                'benefits'
            ]);
        });
    }
};
