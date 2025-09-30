<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class CreateHiringManagerUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create or update the Hiring Manager account
        User::updateOrCreate(
            ['email' => 'hrmanager@gmail.com'],
            [
                'name' => 'Quandale Dingle',
                'password' => 'password', // Will be hashed by User model casts
                'role' => 'hiring_manager',
                'status' => 'active',
            ]
        );
    }
}
