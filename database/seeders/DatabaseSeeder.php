<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@jobseeker.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'designation' => 'Platform Administrator',
        ]);

        User::create([
            'name' => 'Jane Employer',
            'email' => 'employer@jobseeker.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'designation' => 'HR Manager',
        ]);

        User::create([
            'name' => 'John Seeker',
            'email' => 'seeker@jobseeker.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'designation' => 'Software Developer',
        ]);

        $categories = [
            'Technology', 'Marketing', 'Finance', 'Healthcare',
            'Education', 'Design', 'Sales', 'Engineering',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name, 'status' => 1]);
        }

        $jobTypes = ['Full Time', 'Part Time', 'Contract', 'Remote', 'Internship'];

        foreach ($jobTypes as $name) {
            JobType::create(['name' => $name, 'status' => 1]);
        }

        Job::factory(12)->create(['user_id' => 2, 'status' => 1]);

        Job::whereIn('id', [1, 2, 3])->update(['isFeatured' => 1]);
    }
}
