<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@taskmanager.test'],
            ['name' => 'Demo User', 'password' => Hash::make('password')]
        );

        // Start clean, so running the seeder twice never duplicates tasks.
        $user->tasks()->delete();

        $tasks = [
            ['Finalize project proposal', 'Review scope, budget and timeline before sending it to the client.', now()->subDays(3), 'pending'],
            ['Fix login redirect bug', 'Users are sent to the wrong page after a password reset.', now()->subDay(), 'pending'],
            ['Prepare client presentation', 'Slides for Thursday: progress, demo and next steps.', now()->addDays(2), 'pending'],
            ['Update API documentation', 'Document the new task endpoints and example responses.', now()->addDays(6), 'pending'],
            ['Plan sprint retrospective', 'Collect feedback from the team and draft talking points.', null, 'pending'],
            ['Set up database backups', 'Schedule nightly backups and verify a test restore.', now()->subDays(5), 'completed'],
            ['Review pull requests', 'Go through the open pull requests and leave feedback.', now()->subDays(2), 'completed'],
            ['Design onboarding email', 'Write the welcome email for new users.', now()->addDay(), 'completed'],
        ];

        foreach ($tasks as [$title, $description, $dueDate, $status]) {
            $user->tasks()->create([
                'title' => $title,
                'description' => $description,
                'due_date' => $dueDate,
                'status' => $status,
            ]);
        }
    }
}
