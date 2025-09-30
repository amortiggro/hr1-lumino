<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_requisition_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_requisition_request_id')->constrained('job_requisition_requests')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('role')->default('hiring_manager');
            $table->text('comment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_requisition_comments');
    }
};
