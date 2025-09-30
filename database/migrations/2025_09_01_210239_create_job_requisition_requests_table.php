<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('job_requisition_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hr_staff_id')->constrained('users');
            $table->string('title');
            $table->string('department');
            $table->enum('position_type', ['full-time', 'part-time', 'contract', 'internship']);
            $table->enum('urgency', ['low', 'medium', 'high', 'critical']);
            $table->decimal('budget_range', 10, 2)->nullable();
            $table->text('justification');
            $table->text('requirements');
            $table->text('preferred_qualifications')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->datetime('submitted_at');
            $table->datetime('approved_at')->nullable();
            $table->datetime('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_requisition_requests');
    }
};







