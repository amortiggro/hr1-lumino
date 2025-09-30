<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('onboarding_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->string('employee_name');
            $table->datetime('start_date');
            $table->datetime('end_date');
            $table->integer('duration_days');
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending');
            $table->foreignId('scheduled_by')->constrained('users');
            $table->foreignId('assigned_hr_staff')->nullable()->constrained('users');
            $table->boolean('ai_generated')->default(false);
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->string('department');
            $table->string('position');
            $table->enum('onboarding_type', ['standard', 'executive', 'remote', 'contractor'])->default('standard');
            $table->text('notes')->nullable();
            $table->boolean('conflicts_resolved')->default(false);
            $table->integer('completion_percentage')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_schedules');
    }
};







