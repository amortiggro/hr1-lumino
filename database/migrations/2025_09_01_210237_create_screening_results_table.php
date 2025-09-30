<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('screening_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('hr_staff_id')->constrained('users');
            $table->enum('status', ['pending', 'pass', 'fail'])->default('pending');
            $table->integer('skills_rating')->nullable();
            $table->integer('education_rating')->nullable();
            $table->integer('experience_rating')->nullable();
            $table->integer('overall_rating')->nullable();
            $table->text('notes')->nullable();
            $table->enum('recommendation', ['hire', 'no-hire', 'maybe'])->nullable();
            $table->boolean('forwarded_to_admin')->default(false);
            $table->datetime('screened_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('screening_results');
    }
};







