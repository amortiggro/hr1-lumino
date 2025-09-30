<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_requisition_requests', function (Blueprint $table) {
            $table->text('hm_comments')->nullable()->after('admin_notes');
            $table->enum('hm_recommendation', ['proceed', 'hold', 'revise', 'reject'])->nullable()->after('hm_comments');
            $table->foreignId('hm_forwarded_by')->nullable()->constrained('users')->after('hm_recommendation');
            $table->timestamp('hm_forwarded_at')->nullable()->after('hm_forwarded_by');
        });
    }

    public function down(): void
    {
        Schema::table('job_requisition_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hm_forwarded_by');
            $table->dropColumn(['hm_comments', 'hm_recommendation', 'hm_forwarded_at']);
        });
    }
};
