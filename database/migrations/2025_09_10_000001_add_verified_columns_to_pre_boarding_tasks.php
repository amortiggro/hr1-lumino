<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (Schema::hasTable('pre_boarding_tasks')) {
            Schema::table('pre_boarding_tasks', function (Blueprint $table) {
                if (!Schema::hasColumn('pre_boarding_tasks', 'verified_by')) {
                    $table->foreignId('verified_by')->nullable()->constrained('users');
                }
                if (!Schema::hasColumn('pre_boarding_tasks', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable();
                }
                if (!Schema::hasColumn('pre_boarding_tasks', 'verification_notes')) {
                    $table->text('verification_notes')->nullable();
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('pre_boarding_tasks')) {
            Schema::table('pre_boarding_tasks', function (Blueprint $table) {
                if (Schema::hasColumn('pre_boarding_tasks', 'verification_notes')) {
                    $table->dropColumn('verification_notes');
                }
                if (Schema::hasColumn('pre_boarding_tasks', 'verified_at')) {
                    $table->dropColumn('verified_at');
                }
                if (Schema::hasColumn('pre_boarding_tasks', 'verified_by')) {
                    try {
                        $table->dropConstrainedForeignId('verified_by');
                    } catch (Throwable $e) {
                        $table->dropColumn('verified_by');
                    }
                }
            });
        }
    }
};


