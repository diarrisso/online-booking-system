<?php

namespace Tests\Feature\Admin;

use App\Models\MedicalImageAnalysis;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicalImageAnalysisControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_analysis_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.analyses.list'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/MedicalAI/AnalysisList')
            ->has('analyses')
            ->has('patients')
            ->has('filters')
            ->has('imageTypes')
        );
    }

    public function test_admin_can_view_single_analysis(): void
    {
        $patient = Patient::factory()->create();
        $analysis = MedicalImageAnalysis::factory()->create([
            'patient_id' => $patient->id,
            'user_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.analyses.show', $analysis));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/MedicalAI/AnalysisShow')
            ->has('analysis')
        );
    }

    public function test_admin_can_delete_analysis(): void
    {
        $analysis = MedicalImageAnalysis::factory()->create([
            'user_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.medical-ai.analyses.destroy', $analysis));

        $response->assertRedirect(route('admin.medical-ai.analyses.list'));

        $this->assertSoftDeleted('medical_image_analyses', [
            'id' => $analysis->id,
        ]);
    }

    public function test_analysis_list_can_be_filtered_by_patient(): void
    {
        $patient = Patient::factory()->create();
        MedicalImageAnalysis::factory()->count(3)->create([
            'patient_id' => $patient->id,
            'user_id' => $this->admin->id,
        ]);
        MedicalImageAnalysis::factory()->count(2)->create([
            'user_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.analyses.list', ['patient_id' => $patient->id]));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('analyses.total', 3)
        );
    }

    public function test_analysis_list_can_be_filtered_by_image_type(): void
    {
        MedicalImageAnalysis::factory()->count(2)->create([
            'image_type' => 'xray',
            'user_id' => $this->admin->id,
        ]);
        MedicalImageAnalysis::factory()->create([
            'image_type' => 'mri',
            'user_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.analyses.list', ['image_type' => 'xray']));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('analyses.total', 2)
        );
    }

    public function test_analysis_list_can_be_filtered_by_urgency(): void
    {
        MedicalImageAnalysis::factory()->count(2)->create([
            'urgency_level' => 'urgent',
            'user_id' => $this->admin->id,
        ]);
        MedicalImageAnalysis::factory()->create([
            'urgency_level' => 'routine',
            'user_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.analyses.list', ['urgency_level' => 'urgent']));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('analyses.total', 2)
        );
    }

    public function test_unauthenticated_user_cannot_access_analysis_list(): void
    {
        $response = $this->get(route('admin.medical-ai.analyses.list'));

        $response->assertRedirect(route('login'));
    }
}
