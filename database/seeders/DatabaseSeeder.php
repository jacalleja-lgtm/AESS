<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default test user (for quick login/testing)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'evaluator',
        ]);

        // Create a default Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hrsystem.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create a sample Evaluator
        User::create([
            'name' => 'Evaluator User',
            'email' => 'evaluator@hrsystem.com',
            'password' => Hash::make('password123'),
            'role' => 'evaluator',
        ]);

        // Call other seeders (Applicants, etc.)
        $this->call([
            ApplicantSeeder::class,
        ]);
    }
}
