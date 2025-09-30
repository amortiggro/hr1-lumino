<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('submitted_by')->constrained('users');
            $table->string('report_type')->default('progress');
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('status')->default('submitted');
            $table->string('recommendation')->nullable();
            $table->string('outcome')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant_reports');
    }
};
