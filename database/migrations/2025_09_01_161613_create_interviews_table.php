<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications');
            $table->foreignId('job_id')->constrained('jobs');
            $table->foreignId('interviewer_id')->constrained('users');
            $table->datetime('scheduled_at');
            $table->integer('duration_minutes');
            $table->enum('type', ['phone', 'video', 'in-person', 'panel']);
            $table->enum('status', ['scheduled', 'confirmed', 'completed', 'cancelled', 'rescheduled', 'reschedule_requested'])->default('scheduled');
            $table->string('location')->nullable();
            $table->string('meeting_link')->nullable();
            $table->text('notes')->nullable();
            $table->text('feedback')->nullable();
            $table->integer('rating')->nullable();
            $table->enum('recommendation', ['hire', 'no-hire', 'maybe'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
