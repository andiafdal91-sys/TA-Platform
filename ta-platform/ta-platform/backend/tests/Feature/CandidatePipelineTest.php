<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\Vacancy;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatePipelineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_moving_candidate_stage_records_history_and_updates_current_stage(): void
    {
        $department = Department::factory()->create();
        $ta = User::factory()->create([
            'role_id' => Role::where('slug', 'ta')->value('id'),
            'department_id' => $department->id,
        ]);
        $hiringManager = User::factory()->create([
            'role_id' => Role::where('slug', 'hiring_manager')->value('id'),
            'department_id' => $department->id,
        ]);

        $vacancy = Vacancy::factory()->create([
            'department_id' => $department->id,
            'hiring_manager_id' => $hiringManager->id,
            'created_by' => $ta->id,
            'status' => 'active',
        ]);

        $candidate = $this->actingAs($ta, 'sanctum')->postJson('/api/candidates', [
            'vacancy_id' => $vacancy->id,
            'name' => 'Kandidat Uji',
            'email' => 'kandidat@example.com',
        ])->assertCreated()->json();

        $this->actingAs($ta, 'sanctum')
            ->patchJson("/api/candidates/{$candidate['id']}/move-stage", ['to_stage' => 'screening'])
            ->assertOk()
            ->assertJsonPath('current_stage', 'screening');

        $this->actingAs($ta, 'sanctum')
            ->getJson("/api/candidates/{$candidate['id']}/history")
            ->assertOk()
            ->assertJsonCount(2);
    }
}
