<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\AttendanceSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin for InternAbsen System
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@internabsen.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
