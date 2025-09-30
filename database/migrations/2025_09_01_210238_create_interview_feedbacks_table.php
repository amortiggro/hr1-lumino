<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('interview_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
            $table->foreignId('hr_staff_id')->constrained('users');
            $table->enum('feedback_type', ['technical', 'behavioral', 'cultural', 'overall'])->default('overall');
            $table->integer('rating')->nullable();
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->enum('recommendation', ['hire', 'no-hire', 'maybe'])->nullable();
            $table->text('notes')->nullable();
            $table->datetime('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('interview_feedbacks');
    }
};







