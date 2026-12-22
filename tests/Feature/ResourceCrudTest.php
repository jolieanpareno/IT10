<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageMilestones;
use App\Filament\Resources\Pages\ManageProjects;
use App\Filament\Resources\Pages\ManageTasks;
use App\Filament\Resources\Pages\ManageUsers;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ResourceCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private array $details = ['description' => 'Prepare release', 'due_date' => '2027-05-10'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($this->admin);
    }

    private function projectData(): array
    {
        return $this->details + ['name' => 'Release', 'user_id' => $this->admin->id, 'status' => 'planned', 'budget' => 150];
    }

    public function test_new_users_require_a_password(): void
    {
        Livewire::test(ManageUsers::class)
            ->callAction('create', data: ['name' => 'Tester', 'email' => 'tester@example.test', 'password' => ''])
            ->assertHasFormErrors(['password' => 'required']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_users(): void
    {
        $this->crud(ManageUsers::class, User::class, ['name' => 'Tester', 'email' => 'tester@example.test', 'password' => bin2hex(random_bytes(12)), 'is_admin' => false], ['name' => 'Updated tester', 'email' => 'updated@example.test', 'is_admin' => true]);
    }

    public function test_projects(): void
    {
        $this->crud(ManageProjects::class, Project::class, $this->projectData(), ['name' => 'Updated project', 'status' => 'active', 'budget' => 250, 'user_id' => User::factory()->create()->id]);
    }

    public function test_tasks(): void
    {
        $project = Project::create($this->projectData());
        $this->crud(ManageTasks::class, Task::class, $this->details + ['title' => 'Review', 'project_id' => $project->id, 'user_id' => $this->admin->id, 'status' => 'planned', 'completed' => false], ['title' => 'Reviewed', 'completed' => true, 'status' => 'done', 'user_id' => User::factory()->create()->id]);
    }

    public function test_milestones(): void
    {
        $project = Project::create($this->projectData());
        $this->crud(ManageMilestones::class, Milestone::class, $this->details + ['title' => 'Beta', 'project_id' => $project->id, 'completed' => false], ['title' => 'Launch', 'completed' => true, 'due_date' => '2027-06-01']);
    }

    private function crud(string $page, string $model, array $data, array $changes): void
    {
        $this->get($page::getUrl())->assertOk();
        $table = Livewire::test($page);
        $table->callAction('create', data: $data)->assertHasNoFormErrors();
        $password = $data['password'] ?? null;
        unset($data['password']);
        $record = $model::where($data)->sole();
        if ($password) {
            $this->assertTrue(Hash::check($password, $record->password));
        }
        $table->assertCanSeeTableRecords([$record])->assertSee($data['name'] ?? $data['title']);
        $editData = $password ? $changes + ['password' => ''] : $changes;
        $table->callAction(TestAction::make('edit')->table($record), data: $editData)->assertHasNoFormErrors();
        $record->refresh();
        $this->assertDatabaseHas($model, ['id' => $record->id] + $changes + $data);
        if ($password) {
            $this->assertTrue(Hash::check($password, $record->password));
        }
        $table->assertSee($changes['name'] ?? $changes['title']);
        $table->callAction(TestAction::make('delete')->table($record))->assertHasNoFormErrors();
        $this->assertModelMissing($record);
        $table->assertCanNotSeeTableRecords([$record]);
    }
}
