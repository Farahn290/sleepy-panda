<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'email' => 'admin@sleepypanda.com',
            'hashed_password' => Hash::make('password123'),
        ]);

        // Create test users
        User::create([
            'email' => 'user1@example.com',
            'hashed_password' => Hash::make('password123'),
        ]);

        User::create([
            'email' => 'user2@example.com',
            'hashed_password' => Hash::make('password123'),
        ]);

        User::create([
            'email' => 'user3@example.com',
            'hashed_password' => Hash::make('password123'),
        ]);

        User::create([
            'email' => 'user4@example.com',
            'hashed_password' => Hash::make('password123'),
        ]);
    }
}
