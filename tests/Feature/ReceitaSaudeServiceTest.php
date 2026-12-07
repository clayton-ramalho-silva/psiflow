<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ReceitaSaudeService;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReceitaSaudeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_batch_file_formats_16_fields(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico', 'crp_number' => '06/12345']);
        session(['tenant_id' => $tenant->id]);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'e', 'cpf_enc' => 'e', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $encryption = app(EnvelopeEncryptionService::class);
        $paymentId = (string) Str::uuid();
        $encPayer = $encryption->encryptField('12345678900', (string) $tenant->id, 'payments', $paymentId);
        $encBenef = $encryption->encryptField('12345678900', (string) $tenant->id, 'payments', $paymentId);

        $payment = Payment::create([
            'id' => $paymentId,
            'tenant_id' => $tenant->id,
            'patient_id' => $patient->id,
            'amount' => 150.00,
            'payment_date' => '2025-09-15',
            'payer_type' => 'titular',
            'payer_cpf_enc' => base64_encode($encPayer['blob']),
            'beneficiary_cpf_enc' => base64_encode($encBenef['blob']),
            'receipt_issued' => false,
            'key_version' => 1,
        ]);

        $service = app(ReceitaSaudeService::class);
        $content = $service->generateBatchFile($tenant, 2025, 9);

        $lines = explode("\n", trim($content));
        $this->assertCount(1, $lines);
        $fields = explode(';', $lines[0]);
        $this->assertCount(16, $fields);
        $this->assertSame('15/09/2025', $fields[0]);
        $this->assertSame('R01.001.001', $fields[1]);
        $this->assertSame('255', $fields[2]);
        $this->assertSame('150,00', $fields[3]);
        $this->assertSame('PF', $fields[6]);
        $this->assertSame('12345678900', $fields[7]);
        $this->assertSame('S', $fields[13]);
        $this->assertSame('06/12345', $fields[15]);
    }
}
