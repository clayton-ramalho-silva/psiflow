<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Support\Facades\DB;

class ReceitaSaudeService
{
    public function __construct(protected EnvelopeEncryptionService $encryption)
    {
    }

    public function generateBatchFile(Tenant $tenant, int $year, int $month): string
    {
        if (! $tenant->isPsicologa()) {
            throw new \RuntimeException('Receita Saúde batch is only available for psicóloga tenants.');
        }

        $psychologist = User::where('tenant_id', $tenant->id)
            ->whereNotNull('crp_number')
            ->first();

        $professionalCpf = (string) (config('receita_saude.professional_cpf') ?? '');
        $crp = (string) ($psychologist?->crp_number ?? '');

        $payments = Payment::where('tenant_id', $tenant->id)
            ->whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->get();

        $lines = [];
        foreach ($payments as $payment) {
            $payerCpf = $this->decrypt($payment->payer_cpf_enc, (string) $payment->tenant_id, 'payments', (string) $payment->id);
            $beneficiaryCpf = $payment->beneficiary_cpf_enc
                ? $this->decrypt($payment->beneficiary_cpf_enc, (string) $payment->tenant_id, 'payments', (string) $payment->id)
                : $payerCpf;

            $amount = number_format((float) $payment->amount, 2, ',', '');
            $date = $payment->payment_date->format('d/m/Y');

            $line = implode(';', [
                $date,
                'R01.001.001',
                '255',
                $amount,
                '',
                'Sessão de psicoterapia',
                'PF',
                preg_replace('/\D/', '', $payerCpf),
                preg_replace('/\D/', '', $beneficiaryCpf),
                '',
                '',
                '',
                '',
                'S',
                preg_replace('/\D/', '', $professionalCpf),
                $crp,
            ]);

            $lines[] = $line;

            Receipt::create([
                'tenant_id' => $tenant->id,
                'payment_id' => $payment->id,
                'receipt_number' => null,
                'content_hash' => hash('sha256', $line),
                'issued_at' => now(),
            ]);

            $payment->receipt_issued = true;
            $payment->save();
        }

        $content = implode("\n", $lines);

        return mb_convert_encoding($content, 'Windows-1252', 'UTF-8');
    }

    public function unissuedPayments(Tenant $tenant): \Illuminate\Database\Eloquent\Collection
    {
        return Payment::where('tenant_id', $tenant->id)
            ->where('receipt_issued', false)
            ->get();
    }

    protected function decrypt(string $value, string $tenantId, string $table, string $recordId): string
    {
        try {
            return $this->encryption->decryptField(base64_decode($value, true) ?: $value, $tenantId, $table, $recordId);
        } catch (\Throwable $e) {
            return '';
        }
    }
}
