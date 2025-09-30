<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Profile review fields
            $table->foreignId('profile_reviewed_by')->nullable()->constrained('users');
            $table->timestamp('profile_reviewed_at')->nullable();
            $table->unsignedTinyInteger('profile_rating')->nullable();
            $table->text('profile_strengths')->nullable();
            $table->text('profile_concerns')->nullable();
            $table->enum('profile_recommendation', ['proceed','reject','hold'])->nullable();
            $table->text('profile_notes')->nullable();

            // Forward to admin meta
            $table->timestamp('forwarded_to_admin_at')->nullable();
            $table->foreignId('forwarded_by')->nullable()->constrained('users');
            $table->boolean('forwarded_to_admin')->default(false);

            // Training tracking
            $table->unsignedTinyInteger('training_progress')->nullable();
            $table->text('training_notes')->nullable();
            $table->foreignId('training_updated_by')->nullable()->constrained('users');
            $table->timestamp('training_updated_at')->nullable();

            // Orientation tracking
            $table->unsignedTinyInteger('orientation_progress')->nullable();
            $table->text('orientation_notes')->nullable();
            $table->foreignId('orientation_updated_by')->nullable()->constrained('users');
            $table->timestamp('orientation_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropConstrainedForeignIdIfExists('profile_reviewed_by');
            $table->dropColumn(['profile_reviewed_at','profile_rating','profile_strengths','profile_concerns','profile_recommendation','profile_notes']);

            $table->dropConstrainedForeignIdIfExists('forwarded_by');
            $table->dropColumn(['forwarded_to_admin_at','forwarded_to_admin']);

            $table->dropConstrainedForeignIdIfExists('training_updated_by');
            $table->dropColumn(['training_progress','training_notes','training_updated_at']);

            $table->dropConstrainedForeignIdIfExists('orientation_updated_by');
            $table->dropColumn(['orientation_progress','orientation_notes','orientation_updated_at']);
        });
    }
};
