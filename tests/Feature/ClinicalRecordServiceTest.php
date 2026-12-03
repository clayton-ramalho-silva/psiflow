<?php

namespace Tests\Feature;

use App\Models\ClinicalRecord;
use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ClinicalRecordService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicalRecordServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::create([
            'name' => 'Clinica',
            'profile_type' => 'psicologa',
            'plan' => 'semente',
        ]);
        $this->user = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Dra',
            'email' => 'dra@example.com',
            'password' => 'password',
            'role' => 'clinico',
        ]);
        session(['tenant_id' => $this->tenant->id]);
        $this->patient = Patient::create([
            'tenant_id' => $this->tenant->id,
            'display_code' => 'P001',
            'name_enc' => 'enc',
            'cpf_enc' => 'enc',
            'cpf_bidx' => 'bidx',
            'birth_year' => 1990,
            'key_version' => 1,
        ]);
    }

    public function test_add_evolution_creates_hash_chain(): void
    {
        $service = app(ClinicalRecordService::class);

        $r1 = $service->addEvolution($this->patient, ['content' => 'Evolução 1'], $this->user);
        $r2 = $service->addEvolution($this->patient, ['content' => 'Evolução 2'], $this->user);

        $this->assertSame(str_repeat('0', 64), $r1->prev_hash);
        $this->assertSame($r1->content_hash, $r2->prev_hash);
        $this->assertDatabaseCount('audit_logs', 2);
    }

    public function test_records_are_immutable(): void
    {
        $service = app(ClinicalRecordService::class);
        $record = $service->addEvolution($this->patient, ['content' => 'Evolução'], $this->user);

        $this->expectException(\RuntimeException::class);
        $record->update(['content_hash' => 'x']);
    }

    public function test_add_correction_increments_version(): void
    {
        $service = app(ClinicalRecordService::class);
        $original = $service->addEvolution($this->patient, ['content' => 'Evolução'], $this->user);
        $correction = $service->addCorrection($original, 'Correção', $this->user);

        $this->assertSame($original->version + 1, $correction->version);
        $this->assertSame($original->id, $correction->supersedes_id);
    }
}
