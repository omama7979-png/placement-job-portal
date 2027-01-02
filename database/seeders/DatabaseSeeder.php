<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sample candidates
        $candidateUser = User::updateOrCreate(
            ['email' => 'candidate@example.com'],
            [
                'name' => 'Sample Candidate',
                'password' => 'password',
                'role' => 'Candidate',
                'status' => 'active',
            ]
        );

        $candidateProfile = CandidateProfile::updateOrCreate(
            ['user_id' => $candidateUser->id],
            [
                'phone' => '03001234567',
                'location' => 'Karachi',
                'headline' => 'Software Engineering Student',
                'bio' => 'Interested in web development.',
                'education' => 'Software Engineering',
            ]
        );

        // Sample employer
        $employerUser = User::updateOrCreate(
            ['email' => 'employer@example.com'],
            [
                'name' => 'Sample Employer',
                'password' => 'password',
                'role' => 'Employer',
                'status' => 'active',
            ]
        );

        $company = Company::updateOrCreate(
            ['user_id' => $employerUser->id],
            [
                'name' => 'Placement Demo Company',
                'industry' => 'Information Technology',
                'location' => 'Karachi',
                'description' => 'A sample company for testing.',
                'is_verified' => true,
            ]
        );

        // Sample skills
        $php = Skill::firstOrCreate(['name' => 'PHP']);
        $laravel = Skill::firstOrCreate(['name' => 'Laravel']);
        $vue = Skill::firstOrCreate(['name' => 'Vue.js']);

        // Sample opportunity
        $opportunity = Opportunity::updateOrCreate(
            [
                'company_id' => $company->id,
                'title' => 'Junior Laravel Developer',
            ],
            [
                'description' => 'A sample entry-level Laravel opportunity.',
                'location' => 'Karachi',
                'employment_type' => 'Internship',
                'experience_level' => 'Entry Level',
                'salary_min' => 15000,
                'salary_max' => 25000,
                'deadline' => now()->addDays(30)->toDateString(),
                'status' => 'active',
            ]
        );

        $opportunity->skills()->syncWithoutDetaching([
            $php->id,
            $laravel->id,
            $vue->id,
        ]);

        $candidateProfile->skills()->syncWithoutDetaching([
            $php->id,
            $laravel->id,
        ]);

        // Sample application
        $application = Application::updateOrCreate(
            [
                'opportunity_id' => $opportunity->id,
                'candidate_profile_id' => $candidateProfile->id,
            ],
            [
                'status' => 'applied',
                'cover_letter' => 'I am interested in this opportunity.',
                'applied_at' => now(),
            ]
        );

        ApplicationStatusHistory::firstOrCreate(
            [
                'application_id' => $application->id,
                'new_status' => 'applied',
            ],
            [
                'old_status' => null,
                'changed_by' => $candidateUser->id,
                'notes' => 'Application submitted.',
            ]
        );
    }
}
