<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Applicant;
use App\Models\ApplicantProfile;
use App\Models\Job;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ApplicantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample applicants
        $applicants = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567890',
                'address' => '123 Main St, City, State 12345',
                'status' => 'active',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567891',
                'address' => '456 Oak Ave, City, State 12345',
                'status' => 'active',
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike.johnson@example.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567892',
                'address' => '789 Pine Rd, City, State 12345',
                'status' => 'active',
            ],
        ];

        foreach ($applicants as $applicantData) {
            $applicant = Applicant::firstOrCreate(
                ['email' => $applicantData['email']],
                $applicantData
            );

            // Create profile for each applicant if it doesn't exist
            if (!$applicant->profile) {
                ApplicantProfile::create([
                    'applicant_id' => $applicant->id,
                    'skills' => 'PHP, Laravel, MySQL, JavaScript, Vue.js, Git',
                    'education' => 'Bachelor of Science in Computer Science, University of Technology, 2018-2022',
                    'experience' => 'Software Developer at TechCorp (2022-2024), Junior Developer at StartupXYZ (2020-2022)',
                    'summary' => 'Experienced software developer with 4+ years of experience in web development using modern technologies.',
                    'linkedin_url' => 'https://linkedin.com/in/' . strtolower(str_replace(' ', '-', $applicant->name)),
                    'portfolio_url' => 'https://portfolio.' . strtolower(str_replace(' ', '', $applicant->name)) . '.com',
                ]);
            }
        }

        // Create sample jobs if they don't exist
        $adminUser = User::where('role', 'admin')->first();
        if (!$adminUser) {
            $adminUser = User::create([
                'name' => 'Admin User',
                'email' => 'admin@hr1.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }

        $jobs = [
            [
                'title' => 'Senior Software Developer',
                'description' => 'We are looking for an experienced software developer to join our team.',
                'requirements' => '5+ years experience, PHP, Laravel, MySQL, JavaScript',
                'department' => 'Engineering',
                'location' => 'New York, NY',
                'employment_type' => 'full-time',
                'salary_min' => 80000,
                'salary_max' => 120000,
                'status' => 'active',
                'posted_by' => $adminUser->id,
                'deadline' => now()->addDays(30),
                'experience_level' => 'senior',
                'skills_required' => 'PHP, Laravel, MySQL, JavaScript',
                'benefits' => 'Health insurance, 401k, flexible hours',
                'remote_allowed' => false,
            ],
            [
                'title' => 'Frontend Developer',
                'description' => 'Join our frontend team to build amazing user experiences.',
                'requirements' => '3+ years experience, React, Vue.js, CSS, HTML',
                'department' => 'Engineering',
                'location' => 'Remote',
                'employment_type' => 'full-time',
                'salary_min' => 60000,
                'salary_max' => 90000,
                'status' => 'active',
                'posted_by' => $adminUser->id,
                'deadline' => now()->addDays(30),
                'experience_level' => 'mid',
                'skills_required' => 'React, Vue.js, CSS, HTML',
                'benefits' => 'Health insurance, 401k, remote work',
                'remote_allowed' => true,
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => 'Help us build and maintain our infrastructure.',
                'requirements' => '3+ years experience, AWS, Docker, Kubernetes, CI/CD',
                'department' => 'Engineering',
                'location' => 'San Francisco, CA',
                'employment_type' => 'full-time',
                'salary_min' => 70000,
                'salary_max' => 110000,
                'status' => 'active',
                'posted_by' => $adminUser->id,
                'deadline' => now()->addDays(30),
                'experience_level' => 'mid',
                'skills_required' => 'AWS, Docker, Kubernetes, CI/CD',
                'benefits' => 'Health insurance, 401k, flexible hours',
                'remote_allowed' => true,
            ],
        ];

        foreach ($jobs as $jobData) {
            Job::firstOrCreate(
                ['title' => $jobData['title'], 'department' => $jobData['department']],
                $jobData
            );
        }

        // Create sample applications
        $applicant = Applicant::first();
        $job = Job::first();

        if ($applicant && $job) {
            $nameParts = explode(' ', $applicant->name);
            Application::create([
                'application_number' => 'APP-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'first_name' => $nameParts[0] ?? $applicant->name,
                'last_name' => $nameParts[1] ?? '',
                'email' => $applicant->email,
                'phone' => $applicant->phone,
                'position_applied' => $job->title,
                'source' => 'website',
                'applicant_id' => $applicant->id, // Use actual applicant ID
                'job_id' => $job->id,
                'status' => 'pending',
                'cover_letter' => 'I am excited to apply for this position. I believe my skills and experience make me a great fit for your team.',
                'applied_at' => now(),
            ]);
        }
    }
}
