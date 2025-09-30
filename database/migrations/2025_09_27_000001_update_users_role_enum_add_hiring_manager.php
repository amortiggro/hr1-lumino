<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Expand the users.role enum to include 'hiring_manager'
        // This uses a raw ALTER because the existing column appears to be an ENUM in your DB
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','hr_staff','applicant','hiring_manager') NOT NULL DEFAULT 'applicant'");
    }

    public function down(): void
    {
        // Revert to the previous enum list (best-effort; adjust if your previous list was different)
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','hr_staff','applicant') NOT NULL DEFAULT 'applicant'");
    }
};
