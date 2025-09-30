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
        if (!Schema::hasTable('orientation_tracking')) {
            Schema::create('orientation_tracking', function (Blueprint $table) {
                $table->id();
                $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
                $table->string('orientation_type')->default('general');
                $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->text('completion_notes')->nullable();
                $table->foreignId('facilitator_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('location')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('orientation_tracking', function (Blueprint $table) {
                // Add missing fields if they don't exist
                if (!Schema::hasColumn('orientation_tracking', 'applicant_id')) {
                    $table->foreignId('applicant_id')->first()->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('orientation_tracking', 'orientation_type')) {
                    $table->string('orientation_type')->after('applicant_id')->default('general');
                }
                if (!Schema::hasColumn('orientation_tracking', 'completion_notes')) {
                    $table->text('completion_notes')->nullable()->after('completed_at');
                }
                if (!Schema::hasColumn('orientation_tracking', 'facilitator_id')) {
                    $table->foreignId('facilitator_id')->nullable()->after('completion_notes')->constrained('users')->onDelete('set null');
                }
                if (!Schema::hasColumn('orientation_tracking', 'location')) {
                    $table->string('location')->nullable()->after('facilitator_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orientation_tracking')) {
            Schema::table('orientation_tracking', function (Blueprint $table) {
                $table->dropForeign(['applicant_id', 'facilitator_id']);
                $table->dropColumn(['applicant_id', 'orientation_type', 'completion_notes', 'facilitator_id', 'location']);
            });
        }
    }
};
