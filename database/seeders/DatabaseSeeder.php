<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Ensure a known login exists
        User::updateOrCreate(
            ['email' => 'msetiawanrizki@gmail.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('AURA4EVER123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
