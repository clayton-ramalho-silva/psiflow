<?php

namespace Tests\Unit;

use App\Models\Tenant;
use App\Services\TenantProfileService;
use PHPUnit\Framework\TestCase;

class TenantProfileServiceTest extends TestCase
{
    protected TenantProfileService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TenantProfileService();
    }

    public function test_psicologa_rules_require_crp_and_enable_features(): void
    {
        $tenant = new Tenant(['profile_type' => 'psicologa']);
        $rules = $this->service->getRules($tenant);

        $this->assertTrue($rules['requires_crp']);
        $this->assertTrue($rules['enables_cfp_documents']);
        $this->assertTrue($rules['enables_receita_saude']);
        $this->assertTrue($rules['show_psychological_reports']);
        $this->assertSame('Paciente', $rules['terminology']['patient']);
        $this->assertSame('Prontuário', $rules['terminology']['record']);
    }

    public function test_psicanalista_rules_do_not_require_crp_and_hide_features(): void
    {
        $tenant = new Tenant(['profile_type' => 'psicanalista']);
        $rules = $this->service->getRules($tenant);

        $this->assertFalse($rules['requires_crp']);
        $this->assertFalse($rules['enables_cfp_documents']);
        $this->assertFalse($rules['enables_receita_saude']);
        $this->assertFalse($rules['show_psychological_reports']);
        $this->assertSame('Analisando', $rules['terminology']['patient']);
        $this->assertSame('Registro de Sessão', $rules['terminology']['record']);
    }
}
