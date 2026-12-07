<?php

namespace Tests\Feature;

use App\Mail\PaymentReceiptMail;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentReceiptMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_mail_renders(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $patient = Patient::create([
            'tenant_id' => $tenant->id,
            'display_code' => 'P-0001',
            'name_enc' => 'enc',
            'cpf_enc' => 'enc',
            'cpf_bidx' => 'bidx',
            'birth_year' => 1990,
            'key_version' => 1,
        ]);
        $payment = Payment::create([
            'tenant_id' => $tenant->id,
            'patient_id' => $patient->id,
            'amount' => 100.50,
            'status' => 'paid',
            'payment_date' => now(),
            'receipt_issued' => true,
        ]);

        $mail = new PaymentReceiptMail($payment);
        $rendered = $mail->render();

        $this->assertStringContainsString('Recibo de pagamento', $rendered);
        $this->assertStringContainsString('100,50', $rendered);
    }
}
