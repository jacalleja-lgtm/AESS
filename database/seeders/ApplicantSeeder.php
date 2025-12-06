<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Applicant;

class ApplicantSeeder extends Seeder
{
    public function run(): void
    {
        // Check if there's already at least one applicant
        if (Applicant::count() == 0) {
            Applicant::create([
                'full_name' => 'John Doe',
                'email' => 'johndoe@example.com',
                'position_applied' => 'Software Developer',
                'education' => 'BS Computer Science',
                'skills' => 'Laravel, PHP, JavaScript',
                'experience' => '2 years at TechCorp',
                'total_score' => 0
            ]);
        }
    }
}
