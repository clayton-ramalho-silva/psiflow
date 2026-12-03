<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use App\Services\CfpDocumentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CfpDocumentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_contract_creates_document(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico', 'crp_number' => '06/12345']);
        session(['tenant_id' => $tenant->id]);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'e', 'cpf_enc' => 'e', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $service = app(CfpDocumentService::class);
        $doc = $service->generateOnlineTherapyContract($patient, $user);

        $this->assertSame('contrato_online', $doc->type);
        $this->assertDatabaseHas('documents', ['id' => $doc->id]);
    }

    public function test_cfp_document_requires_devolutiva(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico', 'crp_number' => '06/12345']);
        session(['tenant_id' => $tenant->id]);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'e', 'cpf_enc' => 'e', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $service = app(CfpDocumentService::class);

        $this->expectException(\RuntimeException::class);
        $service->generateCfpDocument($patient, $user, 'atestado', ['content' => 'texto']);
    }

    public function test_cfp_document_generates_with_devolutiva(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico', 'crp_number' => '06/12345']);
        session(['tenant_id' => $tenant->id]);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'e', 'cpf_enc' => 'e', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $service = app(CfpDocumentService::class);
        $doc = $service->generateCfpDocument($patient, $user, 'atestado', [
            'content' => 'Atestado de comparecimento',
            'devolutiva_realizada' => true,
        ]);

        $this->assertSame('atestado', $doc->type);
        $this->assertTrue($doc->devolutiva_realizada);
    }
}
