<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@eclo.test'],
            [
                'name' => 'Admin User',
                'password' => 'password',
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'owner@eclo.test'],
            [
                'name' => 'Business Owner',
                'password' => 'password',
                'role' => UserRole::BusinessOwner,
                'email_verified_at' => now(),
            ]
        );
    }
}
