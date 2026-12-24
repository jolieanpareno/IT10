<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Milestone;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Alex Reyes', 'email' => 'alex.reyes@example.test'],
            ['name' => 'Bianca Flores', 'email' => 'bianca.flores@example.test'],
            ['name' => 'Daniel Cruz', 'email' => 'daniel.cruz@example.test'],
        ];

        $userModels = [];

        foreach ($users as $userData) {
            $userModels[$userData['email']] = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make(Str::random(32)),
                    'is_admin' => false,
                ]
            );

            $userModels[$userData['email']]->update(['name' => $userData['name']]);
        }

        $eventModels = [];

        $events = [
            [
                'name' => 'Campus Technology Fair',
                'organizer_id' => $userModels['alex.reyes@example.test']->id,
                'status' => 'Active',
                'event_date' => '2027-03-15',
                'budget' => 25000,
                'description' => 'A campus event showcasing student technology projects, software applications, and innovative ideas.',
            ],
            [
                'name' => 'Community Sports Festival',
                'organizer_id' => $userModels['bianca.flores@example.test']->id,
                'status' => 'Planned',
                'event_date' => '2027-04-20',
                'budget' => 30000,
                'description' => 'A campus sports event featuring different competitions and activities for students.',
            ],
            [
                'name' => 'Career and Internship Expo',
                'organizer_id' => $userModels['daniel.cruz@example.test']->id,
                'status' => 'Done',
                'event_date' => '2026-10-10',
                'budget' => 18000,
                'description' => 'A campus event connecting students with companies offering career opportunities and internships.',
            ],
        ];

        foreach ($events as $eventData) {
            $eventModels[$eventData['name']] = Event::updateOrCreate(
                ['name' => $eventData['name']],
                $eventData
            );
        }

        Task::updateOrCreate(
            ['title' => 'Prepare registration booth'],
            [
                'event_id' => $eventModels['Campus Technology Fair']->id,
                'user_id' => $userModels['alex.reyes@example.test']->id,
                'status' => 'Active',
                'due_date' => '2027-02-20',
                'completed' => false,
                'description' => 'Prepare the registration booth and organize the attendance list for participating students.',
            ]
        );

        Task::updateOrCreate(
            ['title' => 'Prepare sports equipment'],
            [
                'event_id' => $eventModels['Community Sports Festival']->id,
                'user_id' => $userModels['bianca.flores@example.test']->id,
                'status' => 'Planned',
                'due_date' => '2027-03-25',
                'completed' => false,
                'description' => 'Prepare and check the sports equipment needed for the scheduled competitions.',
            ]
        );

        Task::updateOrCreate(
            ['title' => 'Confirm participating companies'],
            [
                'event_id' => $eventModels['Career and Internship Expo']->id,
                'user_id' => $userModels['daniel.cruz@example.test']->id,
                'status' => 'Done',
                'due_date' => '2026-09-25',
                'completed' => true,
                'description' => 'Contact participating companies and confirm their attendance at the career expo.',
            ]
        );

        Milestone::updateOrCreate(
            ['title' => 'Event venue confirmed'],
            [
                'event_id' => $eventModels['Campus Technology Fair']->id,
                'due_date' => '2027-01-30',
                'completed' => false,
                'description' => 'Confirm the event venue and finalize the event schedule.',
            ]
        );

        Milestone::updateOrCreate(
            ['title' => 'Sports event permits approved'],
            [
                'event_id' => $eventModels['Community Sports Festival']->id,
                'due_date' => '2027-02-15',
                'completed' => false,
                'description' => 'Complete the requirements and obtain approval for the event.',
            ]
        );

        Milestone::updateOrCreate(
            ['title' => 'Career expo successfully conducted'],
            [
                'event_id' => $eventModels['Career and Internship Expo']->id,
                'due_date' => '2026-10-10',
                'completed' => true,
                'description' => 'Complete the career expo and verify that all scheduled activities have been conducted.',
            ]
        );
    }
}
