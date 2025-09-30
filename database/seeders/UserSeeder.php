<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hr.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+1234567890',
            'address' => '123 Admin Street, City, State',
            'status' => 'active',
        ]);

        // Create HR Staff User
        User::create([
            'name' => 'HR Manager',
            'email' => 'hr@hr.com',
            'password' => Hash::make('password'),
            'role' => 'hr_staff',
            'phone' => '+1234567891',
            'address' => '456 HR Avenue, City, State',
            'status' => 'active',
        ]);

        // Create Applicant User
        User::create([
            'name' => 'John Applicant',
            'email' => 'applicant@hr.com',
            'password' => Hash::make('password'),
            'role' => 'applicant',
            'phone' => '+1234567892',
            'address' => '789 Applicant Road, City, State',
            'status' => 'active',
        ]);
    }
}
