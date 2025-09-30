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
        Schema::table('interviews', function (Blueprint $table) {
            $table->foreignId('applicant_id')->after('application_id')->constrained()->onDelete('cascade');
            $table->boolean('applicant_confirmed')->after('recommendation')->default(false);
            $table->timestamp('confirmed_at')->after('applicant_confirmed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->dropForeign(['applicant_id']);
            $table->dropColumn(['applicant_id', 'applicant_confirmed', 'confirmed_at']);
        });
    }
};
