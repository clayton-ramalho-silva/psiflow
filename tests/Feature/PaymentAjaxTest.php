<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentAjaxTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_crud_and_issue_receipt(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico']);
        $this->actingAs($user)->withSession(['tenant_id' => $tenant->id]);

        $patient = Patient::create([
            'tenant_id' => $tenant->id,
            'display_code' => 'P-0001',
            'name_enc' => 'enc',
            'cpf_enc' => 'enc',
            'cpf_bidx' => 'bidx',
            'birth_year' => 1990,
            'key_version' => 1,
        ]);

        $create = $this->postJson('/ajax/payments', [
            'patient_id' => $patient->id,
            'amount' => 150.00,
            'payment_date' => '2026-12-03',
            'payer_type' => 'titular',
        ]);
        $create->assertStatus(201)->assertJson(['success' => true]);
        $paymentId = $create->json('payment.id');

        $list = $this->getJson('/ajax/payments?from=2026-12-01&to=2026-12-31');
        $list->assertOk()->assertJson(['success' => true]);
        $this->assertCount(1, $list->json('data'));

        $update = $this->putJson('/ajax/payments/' . $paymentId, [
            'amount' => 200.00,
        ]);
        $update->assertOk()->assertJson(['success' => true]);
        $this->assertEquals(200.0, $update->json('payment.amount'));

        $markPaid = $this->postJson('/ajax/payments/' . $paymentId . '/mark-paid');
        $markPaid->assertOk()->assertJson(['success' => true]);
        $this->assertEquals('paid', $markPaid->json('payment.status'));

        $issue = $this->postJson('/ajax/payments/' . $paymentId . '/issue-receipt');
        $issue->assertOk()->assertJson(['success' => true]);
        $this->assertTrue($issue->json('payment.receipt_issued'));
    }
}