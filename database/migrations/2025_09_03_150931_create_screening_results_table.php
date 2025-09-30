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
        Schema::table('screening_results', function (Blueprint $table) {
            $table->foreignId('applicant_id')->after('application_id')->constrained()->onDelete('cascade');
            $table->string('screening_type')->after('applicant_id')->default('general');
            $table->enum('result', ['pass', 'fail', 'pending'])->after('screening_type')->default('pending');
            $table->integer('score')->after('result')->nullable();
            $table->foreignId('screened_by')->nullable()->after('score')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screening_results', function (Blueprint $table) {
            $table->dropForeign(['applicant_id', 'screened_by']);
            $table->dropColumn(['applicant_id', 'screening_type', 'result', 'score', 'screened_by']);
        });
    }
};
