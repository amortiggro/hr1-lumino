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
        Schema::create('hr_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('requirements');
            $table->string('location');
            $table->decimal('salary_min', 10, 2);
            $table->decimal('salary_max', 10, 2);
            $table->enum('employment_type', ['full-time', 'part-time', 'contract', 'internship']);
            $table->string('department');
            $table->enum('status', ['active', 'inactive', 'closed'])->default('active');
            $table->foreignId('posted_by')->constrained('users');
            $table->foreignId('requisition_id')->nullable()->constrained('job_requisition_requests');
            $table->datetime('deadline');
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'executive']);
            $table->text('skills_required')->nullable();
            $table->text('benefits')->nullable();
            $table->boolean('remote_allowed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_jobs');
    }
};
