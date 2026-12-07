<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_list_summary_and_unissued(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico']);
        session(['tenant_id' => $tenant->id]);

        $patient = Patient::create([
            'tenant_id' => $tenant->id,
            'display_code' => 'P-0001',
            'name_enc' => 'enc',
            'cpf_enc' => 'enc',
            'cpf_bidx' => 'bidx',
            'birth_year' => 1990,
            'key_version' => 1,
        ]);

        $service = app(PaymentService::class);

        $payment = $service->create([
            'patient_id' => $patient->id,
            'amount' => 150.00,
            'payment_date' => '2026-12-03',
            'payer_type' => 'titular',
            'payer_name' => 'Ana Silva',
            'payer_cpf' => '12345678900',
            'beneficiary_cpf' => '12345678900',
        ], $user);

        $this->assertNotNull($payment->id);
        $this->assertSame($tenant->id, $payment->tenant_id);
        $this->assertSame($patient->id, $payment->patient_id);
        $this->assertFalse((bool) $payment->receipt_issued);

        $list = $service->listForPeriod(
            \Carbon\Carbon::parse('2026-12-01'),
            \Carbon\Carbon::parse('2026-12-31'),
            ['tenant_id' => $tenant->id]
        );
        $this->assertCount(1, $list);

        $summary = $service->summaryForMonth(2026, 12, $tenant->id);
        $this->assertSame(1, $summary['count']);
        $this->assertEquals(150.0, $summary['total']);
        $this->assertEquals(0.0, $summary['issued']);
        $this->assertEquals(150.0, $summary['pending']);

        $unissued = $service->unissued($tenant->id);
        $this->assertCount(1, $unissued);
    }
}