<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetUserPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:reset-passwords {password=password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all user passwords to a specified password (default: password)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $password = $this->argument('password');
        $hashedPassword = Hash::make($password);

        $count = User::count();
        User::query()->update(['password' => $hashedPassword]);

        $this->info("Successfully reset passwords for {$count} users to: {$password}");

        return 0;
    }
}









