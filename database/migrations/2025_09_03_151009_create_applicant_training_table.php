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
        Schema::table('applicant_training', function (Blueprint $table) {
            // Add missing fields if they don't exist
            if (!Schema::hasColumn('applicant_training', 'module_description')) {
                $table->text('module_description')->nullable()->after('module_name');
            }
            if (!Schema::hasColumn('applicant_training', 'completion_notes')) {
                $table->text('completion_notes')->nullable()->after('completed_at');
            }
            if (!Schema::hasColumn('applicant_training', 'score')) {
                $table->integer('score')->nullable()->after('completion_notes');
            }
            if (!Schema::hasColumn('applicant_training', 'max_score')) {
                $table->integer('max_score')->nullable()->after('score');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicant_training', function (Blueprint $table) {
            $table->dropColumn(['module_description', 'completion_notes', 'score', 'max_score']);
        });
    }
};
