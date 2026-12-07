<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ClinicalRecordService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportPatientRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_creates_pdf_and_audit_log(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico']);
        session(['tenant_id' => $tenant->id]);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'e', 'cpf_enc' => 'e', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $service = app(ClinicalRecordService::class);
        $service->addEvolution($patient, ['content' => 'Evolução 1'], $user);

        $path = $service->exportPatientRecord($patient);

        $this->assertFileExists($path);
        $this->assertDatabaseHas('audit_logs', ['action' => 'export_patient_record']);
    }
}
