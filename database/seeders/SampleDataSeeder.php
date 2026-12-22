<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $samples = [
                ['Mia Santos', 'Library Catalog', 'active', 12000, 21,
                    'Help students find available books.', 'Import book titles', 'Check the ISBN and author for each book.', 'Catalog ready for review'],
                ['Leo Cruz', 'Campus Map', 'planned', 8500, 35,
                    'Map accessible routes between classrooms.', 'Survey building entrances', 'Record ramps and elevators near each entrance.', 'Route survey approved'],
                ['Ana Reyes', 'Club Registration', 'done', 5000, -2,
                    'Collect sign-ups for student organizations.', 'Verify registration emails', 'Confirm that each applicant receives a receipt.', 'Registration launched'],
            ];

            foreach ($samples as [$name, $projectName, $status, $budget, $days, $description, $task, $instructions, $milestone]) {
                $user = User::firstOrCreate(
                    ['email' => Str::slug($name).'@example.test'],
                    ['name' => $name, 'password' => Str::random(48), 'is_admin' => false]
                );
                $due = today()->addDays($days);
                $project = $user->projects()->firstOrCreate(
                    ['name' => $projectName],
                    compact('status', 'budget', 'description') + ['due_date' => $due->toDateString()]
                );
                $completed = $status === 'done';
                $project->tasks()->firstOrCreate(['title' => $task], [
                    'user_id' => $user->id,
                    'description' => $instructions,
                    'status' => $status,
                    'completed' => $completed,
                    'due_date' => $due->copy()->subDays(3)->toDateString(),
                ]);
                $project->milestones()->firstOrCreate(['title' => $milestone], [
                    'description' => 'Confirm completion of the project task: '.$task.'.',
                    'completed' => $completed,
                    'due_date' => $due->toDateString(),
                ]);
            }
        });
    }
}
