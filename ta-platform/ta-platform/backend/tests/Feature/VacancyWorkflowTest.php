<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    private function makeUser(string $roleSlug): User
    {
        $department = Department::factory()->create();

        return User::factory()->create([
            'role_id' => Role::where('slug', $roleSlug)->value('id'),
            'department_id' => $department->id,
        ]);
    }

    public function test_ta_can_create_and_submit_vacancy_and_hr_manager_can_approve(): void
    {
        $ta = $this->makeUser('ta');
        $hiringManager = $this->makeUser('hiring_manager');
        $hrManager = $this->makeUser('hr_manager');

        $response = $this->actingAs($ta, 'sanctum')->postJson('/api/vacancies', [
            'position' => 'Backend Engineer',
            'department_id' => $ta->department_id,
            'hiring_manager_id' => $hiringManager->id,
            'target_join_date' => now()->addMonth()->toDateString(),
            'priority' => 'high',
            'employment_type' => 'permanent',
            'budget' => 15_000_000,
        ]);

        $response->assertCreated();
        $vacancyId = $response->json('id');

        $this->actingAs($ta, 'sanctum')
            ->postJson("/api/vacancies/{$vacancyId}/submit")
            ->assertOk()
            ->assertJsonPath('status', 'pending_hr_approval');

        $this->actingAs($hrManager, 'sanctum')
            ->postJson("/api/vacancies/{$vacancyId}/decide", ['decision' => 'approved'])
            ->assertOk()
            ->assertJsonPath('status', 'active');
    }

    public function test_interviewer_cannot_create_vacancy(): void
    {
        $interviewer = $this->makeUser('interviewer');
        $hiringManager = $this->makeUser('hiring_manager');

        $this->actingAs($interviewer, 'sanctum')->postJson('/api/vacancies', [
            'position' => 'QA Engineer',
            'department_id' => $interviewer->department_id,
            'hiring_manager_id' => $hiringManager->id,
            'target_join_date' => now()->addMonth()->toDateString(),
            'priority' => 'medium',
            'employment_type' => 'permanent',
        ])->assertForbidden();
    }
}
