<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('orientation_tracking')) {
            Schema::create('orientation_tracking', function (Blueprint $table) {
                $table->id();
                $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
                $table->string('department');
                $table->date('scheduled_date');
                $table->enum('status', ['pending', 'scheduled', 'completed'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('orientation_tracking');
    }
};
