<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pawfinder.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '+36 30 111 2222',
            'bio' => 'PawFinder platform administrator.',
            'is_admin' => true,
        ]);

        // Regular users
        User::create([
            'name' => 'Anna Kovács',
            'email' => 'anna@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '+36 20 333 4444',
            'bio' => 'Animal lover and volunteer at the local shelter.',
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'Peter Nagy',
            'email' => 'peter@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '+36 70 555 6666',
            'bio' => 'Looking to adopt my first dog!',
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'Emma Tóth',
            'email' => 'emma@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '+36 30 777 8888',
            'bio' => 'Cat rescue enthusiast from Budapest.',
            'is_admin' => false,
        ]);
    }
}