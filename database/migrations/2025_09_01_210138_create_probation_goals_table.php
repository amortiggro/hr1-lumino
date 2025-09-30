<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('probation_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->string('goal_title');
            $table->text('goal_description');
            $table->enum('category', ['technical', 'soft_skills', 'productivity', 'compliance', 'other']);
            $table->integer('target_percentage')->default(100);
            $table->date('target_date');
            $table->enum('status', ['active', 'completed', 'failed'])->default('active');
            $table->integer('current_progress')->default(0);
            $table->text('assessment_notes')->nullable();
            $table->foreignId('assessed_by')->nullable()->constrained('users');
            $table->timestamp('assessed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('probation_goals');
    }
};
