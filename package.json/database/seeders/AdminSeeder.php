<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Check if admin already exists
        if (!Admin::where('username', 'admin')->exists()) {
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin12345'), // Ganti dengan password yang lebih aman
        ]);
            $this->command->info('Admin user created.');
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}