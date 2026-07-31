<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            'Website Redesign' => [
                'Draft homepage wireframes',
                'Choose color palette',
                'Build navigation component',
            ],
            'Mobile App' => [
                'Set up authentication flow',
                'Design onboarding screens',
                'Implement push notifications',
            ],
        ];

        foreach ($projects as $projectName => $taskNames) {
            $project = Project::query()->create(['name' => $projectName]);

            foreach ($taskNames as $index => $taskName) {
                Task::query()->create([
                    'project_id' => $project->id,
                    'name' => $taskName,
                    'priority' => $index + 1,
                ]);
            }
        }
    }
}
