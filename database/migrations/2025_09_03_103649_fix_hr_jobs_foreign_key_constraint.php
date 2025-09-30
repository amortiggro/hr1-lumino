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
        Schema::table('hr_jobs', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['requisition_id']);

            // Add the correct foreign key constraint
            $table->foreign('requisition_id')->references('id')->on('job_requisition_requests');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_jobs', function (Blueprint $table) {
            // Drop the correct foreign key constraint
            $table->dropForeign(['requisition_id']);

            // Restore the original foreign key constraint
            $table->foreign('requisition_id')->references('id')->on('job_requisitions');
        });
    }
};
