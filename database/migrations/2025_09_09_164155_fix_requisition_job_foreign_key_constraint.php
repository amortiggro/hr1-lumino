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
        Schema::table('requisition_to_hire', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['job_id']);

            // Recreate the foreign key constraint to reference hr_jobs table
            $table->foreign('job_id')->references('id')->on('hr_jobs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requisition_to_hire', function (Blueprint $table) {
            // Drop the hr_jobs foreign key constraint
            $table->dropForeign(['job_id']);

            // Recreate the original foreign key constraint to jobs table
            $table->foreign('job_id')->references('id')->on('jobs')->onDelete('cascade');
        });
    }
};