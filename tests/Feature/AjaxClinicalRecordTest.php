<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AjaxClinicalRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_store_returns_card(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico']);
        session(['tenant_id' => $tenant->id]);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'enc', 'cpf_enc' => 'enc', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $response = $this->actingAs($user)
            ->withSession(['tenant_id' => $tenant->id])
            ->postJson('/ajax/clinical-records/store', [
                'patient_id' => $patient->id,
                'content' => 'Evolução AJAX',
            ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertStringContainsString('Evolução AJAX', $response->json('card'));
    }
}
