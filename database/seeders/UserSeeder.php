<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::create([
            'name' => 'HR Admin',
            'email' => 'admin@hrsystem.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Sample evaluator
        User::create([
            'name' => 'Evaluator User',
            'email' => 'evaluator@hrsystem.com',
            'password' => Hash::make('password123'),
            'role' => 'evaluator',
        ]);
    }
}
