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
        Schema::table('onboarding_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('onboarding_schedules', 'completion_percentage')) {
                $table->integer('completion_percentage')->default(0)->after('conflicts_resolved');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('onboarding_schedules', function (Blueprint $table) {
            $table->dropColumn('completion_percentage');
        });
    }
};
