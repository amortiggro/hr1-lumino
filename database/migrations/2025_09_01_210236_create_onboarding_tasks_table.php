<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('onboarding_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('onboarding_schedule_id')->constrained('onboarding_schedules')->onDelete('cascade');
            $table->string('task_name');
            $table->text('task_description');
            $table->datetime('due_date');
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'overdue'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('task_type', ['documentation', 'training', 'setup', 'meeting', 'compliance'])->default('documentation');
            $table->integer('estimated_duration')->nullable(); // in minutes
            $table->datetime('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_tasks');
    }
};







