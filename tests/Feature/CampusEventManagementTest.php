<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Milestone;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\SampleDataSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CampusEventManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_crud(): void
    {
        $user = User::create(['name' => 'Create User', 'email' => 'create@example.test', 'password' => 'secret', 'is_admin' => false]);
        $this->assertDatabaseHas('users', ['id' => $user->id]);

        $this->assertSame('Create User', User::findOrFail($user->id)->name);

        $user->update(['name' => 'Updated User']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated User']);

        $user->delete();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_event_crud(): void
    {
        $user = $this->createUser();
        $event = Event::create($this->eventData($user));
        $this->assertDatabaseHas('events', ['id' => $event->id]);
        $this->assertSame('Test Event', Event::findOrFail($event->id)->name);

        $event->update(['name' => 'Updated Event']);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => 'Updated Event']);

        $event->delete();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_task_crud(): void
    {
        $user = $this->createUser();
        $event = Event::create($this->eventData($user));
        $task = Task::create([
            'title' => 'Test Task',
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => 'Planned',
            'due_date' => '2027-01-01',
            'completed' => false,
            'description' => 'Task description',
        ]);

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
        $this->assertSame('Test Task', Task::findOrFail($task->id)->title);

        $task->update(['title' => 'Updated Task']);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Task']);

        $task->delete();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_milestone_crud(): void
    {
        $user = $this->createUser();
        $event = Event::create($this->eventData($user));
        $milestone = Milestone::create([
            'title' => 'Test Milestone',
            'event_id' => $event->id,
            'due_date' => '2027-01-01',
            'completed' => false,
            'description' => 'Milestone description',
        ]);

        $this->assertDatabaseHas('milestones', ['id' => $milestone->id]);
        $this->assertSame('Test Milestone', Milestone::findOrFail($milestone->id)->title);

        $milestone->update(['title' => 'Updated Milestone']);
        $this->assertDatabaseHas('milestones', ['id' => $milestone->id, 'title' => 'Updated Milestone']);

        $milestone->delete();
        $this->assertDatabaseMissing('milestones', ['id' => $milestone->id]);
    }

    public function test_relationships_and_deletion_constraints(): void
    {
        $user = $this->createUser();
        $event = Event::create($this->eventData($user));

        Task::create([
            'title' => 'Dependent Task',
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => 'Active',
            'due_date' => '2027-01-01',
            'completed' => false,
            'description' => 'Description',
        ]);

        Milestone::create([
            'title' => 'Dependent Milestone',
            'event_id' => $event->id,
            'due_date' => '2027-01-01',
            'completed' => false,
            'description' => 'Description',
        ]);

        $this->assertTrue($event->tasks()->exists());
        $this->assertTrue($event->milestones()->exists());
        $this->assertTrue($user->events()->whereKey($event->id)->exists());

        try {
            $event->delete();
            $this->fail('An event with dependencies should not be deletable.');
        } catch (ValidationException) {
            $this->assertDatabaseHas('events', ['id' => $event->id]);
        }
    }

    public function test_passwords_are_hashed_and_preserved_when_updating(): void
    {
        $user = User::create([
            'name' => 'Password User',
            'email' => 'password@example.test',
            'password' => 'secret-password',
            'is_admin' => false,
        ]);

        $this->assertTrue(Hash::check('secret-password', $user->password));

        $originalPassword = $user->password;
        $user->update(['name' => 'Renamed User']);

        $this->assertSame($originalPassword, $user->fresh()->password);
    }

    public function test_admin_authentication_and_authorization(): void
    {
        $admin = $this->createUser(true);
        $user = $this->createUser();

        $panel = Filament::getPanel('admin');
        $this->assertTrue($admin->canAccessPanel($panel));
        $this->assertFalse($user->canAccessPanel($panel));
    }

    public function test_admin_cannot_be_deleted_and_cannot_remove_own_access(): void
    {
        $admin = $this->createUser(true);
        $this->actingAs($admin);

        try {
            $admin->delete();
            $this->fail('The logged-in administrator should not be deletable.');
        } catch (ValidationException) {
            $this->assertDatabaseHas('users', ['id' => $admin->id]);
        }

        try {
            $admin->update(['is_admin' => false]);
            $this->fail('The logged-in administrator should not remove own administrator access.');
        } catch (ValidationException) {
            $this->assertTrue($admin->fresh()->is_admin);
        }
    }

    public function test_admin_grant_command(): void
    {
        $user = $this->createUser();

        $this->artisan('admin:grant')
            ->expectsQuestion('Enter the email address of the user', $user->email)
            ->expectsOutput("Administrator access granted to {$user->email}.")
            ->assertSuccessful();

        $this->assertTrue($user->fresh()->is_admin);

        $this->artisan('admin:grant')
            ->expectsQuestion('Enter the email address of the user', 'missing@example.test')
            ->expectsOutput('No user was found with that email address.')
            ->assertFailed();
    }

    public function test_sample_seeder_is_idempotent_and_creates_exact_sample_counts(): void
    {
        $this->seed(SampleDataSeeder::class);
        $this->seed(SampleDataSeeder::class);

        $this->assertSame(3, User::whereIn('email', [
            'alex.reyes@example.test',
            'bianca.flores@example.test',
            'daniel.cruz@example.test',
        ])->count());
        $this->assertSame(3, Event::count());
        $this->assertSame(3, Task::count());
        $this->assertSame(3, Milestone::count());
    }

    private function createUser(bool $isAdmin = false): User
    {
        return User::create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'secret-password',
            'is_admin' => $isAdmin,
        ]);
    }

    private function eventData(User $user): array
    {
        return [
            'name' => 'Test Event',
            'organizer_id' => $user->id,
            'status' => 'Planned',
            'event_date' => '2027-01-15',
            'budget' => 10000,
            'description' => 'Test event description',
        ];
    }
}
