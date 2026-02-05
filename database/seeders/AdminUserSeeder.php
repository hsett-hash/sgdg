<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        if (User::where('email', 'admin@sgdg.local')->exists()) {
            $this->command->info('Admin user already exists!');
            return;
        }

        User::create([
            'name' => 'Admin',
            'email' => 'admin@sgdg.local',
            'password' => Hash::make('admin123'),
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@sgdg.local');
        $this->command->info('Password: admin123');
        $this->command->warn('Please change the password after first login!');
    }
}
