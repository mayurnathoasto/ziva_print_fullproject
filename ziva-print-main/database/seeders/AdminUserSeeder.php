<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@zivaprint.com'],
            [
                'name' => 'Ziva Print Admin',
                'email' => 'admin@zivaprint.com',
                'mobile' => null,
                'role' => 'admin',
                'status' => 'active',
                'login_type' => 'email',
                'is_profile_completed' => true,
                'password' => Hash::make('Admin@123456'),
            ]
        );
    }
}