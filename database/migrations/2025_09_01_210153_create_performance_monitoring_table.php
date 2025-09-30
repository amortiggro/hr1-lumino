<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('performance_monitoring', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('assessor_id')->constrained('users');
            $table->date('assessment_date');
            $table->enum('assessment_type', ['weekly', 'monthly', 'final']);
            $table->integer('overall_score')->nullable();
            $table->json('category_scores')->nullable();
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('recommendations')->nullable();
            $table->enum('recommendation', ['continue', 'extend_probation', 'terminate'])->nullable();
            $table->boolean('hr_reviewed')->default(false);
            $table->boolean('admin_reviewed')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('performance_monitoring');
    }
};
