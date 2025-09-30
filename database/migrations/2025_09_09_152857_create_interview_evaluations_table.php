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
        Schema::create('interview_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('interview_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('hr_staff_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');

            // Interview Details
            $table->string('interview_type')->default('general');
            $table->dateTime('interview_date');
            $table->integer('duration_minutes')->default(60);
            $table->string('location')->nullable();

            // Evaluation Scores (1-10 scale)
            $table->integer('technical_skills')->nullable();
            $table->integer('communication_skills')->nullable();
            $table->integer('problem_solving')->nullable();
            $table->integer('cultural_fit')->nullable();
            $table->integer('experience_relevance')->nullable();
            $table->integer('overall_rating')->nullable();

            // Evaluation Results
            $table->enum('recommendation', ['pass', 'fail', 'conditional'])->default('fail');
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('notes')->nullable();
            $table->text('recommendations')->nullable();

            // Status
            $table->enum('status', ['draft', 'submitted', 'reviewed'])->default('draft');
            $table->boolean('is_requisition_created')->default(false);

            $table->timestamps();

            // Indexes
            $table->index(['application_id', 'status']);
            $table->index(['hr_staff_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_evaluations');
    }
};