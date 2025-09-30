<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->json('skills')->nullable();
            $table->json('experience')->nullable();
            $table->json('education')->nullable();
            $table->integer('skill_score')->default(0);
            $table->integer('experience_score')->default(0);
            $table->integer('education_score')->default(0);
            $table->integer('overall_rank')->default(0);
            $table->text('profile_summary')->nullable();
            $table->json('assigned_hr_staff')->nullable();
            $table->boolean('profile_complete')->default(false);
            $table->timestamp('last_updated')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('candidate_profiles');
    }
};
