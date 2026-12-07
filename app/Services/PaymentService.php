<?php

namespace App\Services;

use App\Mail\PaymentReceiptMail;
use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\User;
use App\Services\Security\EnvelopeEncryptionService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(protected EnvelopeEncryptionService $encryption)
    {
    }

    public function create(array $data, User $professional): Payment
    {
        $tenantId = $this->resolveTenantId($professional);

        $patient = null;
        if (! empty($data['patient_id'])) {
            $patient = Patient::findOrFail($data['patient_id']);
            if ((string) $patient->tenant_id !== (string) $tenantId) {
                throw new \RuntimeException('Paciente não pertence ao tenant ativo.');
            }
        } else {
            throw new \RuntimeException('Paciente é obrigatório para o pagamento.');
        }

        $paymentId = (string) Str::uuid();

        $payerNameEnc = null;
        if (! empty($data['payer_name'])) {
            $enc = $this->encryption->encryptField((string) $data['payer_name'], (string) $tenantId, 'payments', $paymentId);
            $payerNameEnc = base64_encode($enc['blob']);
        }

        if (! empty($data['payer_cpf'])) {
            $enc = $this->encryption->encryptField((string) $data['payer_cpf'], (string) $tenantId, 'payments', $paymentId);
            $payerCpfEnc = base64_encode($enc['blob']);
        } else {
            $enc = $this->encryption->encryptField('', (string) $tenantId, 'payments', $paymentId);
            $payerCpfEnc = base64_encode($enc['blob']);
        }

        $beneficiaryCpfEnc = null;
        if (! empty($data['beneficiary_cpf'])) {
            $enc = $this->encryption->encryptField((string) $data['beneficiary_cpf'], (string) $tenantId, 'payments', $paymentId);
            $beneficiaryCpfEnc = base64_encode($enc['blob']);
        }

        $payment = Payment::create([
            'id' => $paymentId,
            'tenant_id' => $tenantId,
            'patient_id' => $patient->id,
            'clinical_record_id' => $data['clinical_record_id'] ?? null,
            'amount' => $data['amount'],
            'payment_date' => isset($data['payment_date']) ? Carbon::parse($data['payment_date'])->toDateString() : now()->toDateString(),
            'payer_type' => $data['payer_type'] ?? 'titular',
            'status' => 'pending',
            'paid_at' => null,
            'payer_name_enc' => $payerNameEnc,
            'payer_cpf_enc' => $payerCpfEnc,
            'beneficiary_cpf_enc' => $beneficiaryCpfEnc,
            'receipt_issued' => (bool) ($data['receipt_issued'] ?? false),
            'key_version' => 1,
        ]);

        $this->audit($professional, 'payment_created', $payment->id, $tenantId);

        return $payment;
    }

    public function update(Payment $payment, array $data, ?User $actor = null): Payment
    {
        $actor = $actor ?? null;
        $tenantId = $actor ? $this->resolveTenantId($actor) : (string) $payment->tenant_id;

        if ((string) $payment->tenant_id !== (string) $tenantId) {
            throw new \RuntimeException('Pagamento não pertence ao tenant ativo.');
        }

        if (isset($data['patient_id'])) {
            $patient = Patient::findOrFail($data['patient_id']);
            if ((string) $patient->tenant_id !== (string) $tenantId) {
                throw new \RuntimeException('Paciente não pertence ao tenant ativo.');
            }
            $payment->patient_id = $patient->id;
        }

        if (array_key_exists('amount', $data)) {
            $payment->amount = $data['amount'];
        }
        if (array_key_exists('payment_date', $data)) {
            $payment->payment_date = Carbon::parse($data['payment_date'])->toDateString();
        }
        if (array_key_exists('payer_type', $data)) {
            $payment->payer_type = $data['payer_type'];
        }
        if (array_key_exists('clinical_record_id', $data)) {
            $payment->clinical_record_id = $data['clinical_record_id'];
        }
        if (array_key_exists('receipt_issued', $data)) {
            $payment->receipt_issued = (bool) $data['receipt_issued'];
        }

        if (! empty($data['payer_name'])) {
            $enc = $this->encryption->encryptField((string) $data['payer_name'], (string) $tenantId, 'payments', (string) $payment->id);
            $payment->payer_name_enc = base64_encode($enc['blob']);
        }
        if (! empty($data['payer_cpf'])) {
            $enc = $this->encryption->encryptField((string) $data['payer_cpf'], (string) $tenantId, 'payments', (string) $payment->id);
            $payment->payer_cpf_enc = base64_encode($enc['blob']);
        }
        if (! empty($data['beneficiary_cpf'])) {
            $enc = $this->encryption->encryptField((string) $data['beneficiary_cpf'], (string) $tenantId, 'payments', (string) $payment->id);
            $payment->beneficiary_cpf_enc = base64_encode($enc['blob']);
        }

        $payment->save();

        if ($actor) {
            $this->audit($actor, 'payment_updated', $payment->id, $tenantId);
        }

        return $payment;
    }

    public function listForPeriod(Carbon $from, Carbon $to, array $filters = []): Collection
    {
        $query = Payment::query()->whereBetween('payment_date', [$from->toDateString(), $to->toDateString()]);

        if (! empty($filters['tenant_id'])) {
            $query->where('tenant_id', $filters['tenant_id']);
        }
        if (! empty($filters['patient_id'])) {
            $query->where('patient_id', $filters['patient_id']);
        }
        if (isset($filters['receipt_issued'])) {
            $query->where('receipt_issued', (bool) $filters['receipt_issued']);
        }
        if (! empty($filters['status'])) {
            // status is derived from receipt_issued for now
        }

        return $query->orderBy('payment_date', 'desc')->get();
    }

    public function summaryForMonth(int $year, int $month, ?string $tenantId = null): array
    {
        $query = Payment::query()
            ->whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month);

        if ($tenantId) {
            $query->where('tenant_id', $tenantId);
        }

        $payments = $query->get();

        $total = (float) $payments->sum('amount');
        $issued = (float) $payments->where('receipt_issued', true)->sum('amount');
        $pending = (float) $payments->where('receipt_issued', false)->sum('amount');

        return [
            'count' => $payments->count(),
            'total' => $total,
            'issued' => $issued,
            'pending' => $pending,
            'receipts_issued' => $payments->where('receipt_issued', true)->count(),
        ];
    }

    public function markPaid(Payment $payment, ?User $actor = null): Payment
    {
        $tenantId = (string) $payment->tenant_id;
        if ($actor) {
            $actorTenant = $this->resolveTenantId($actor);
            if ($actorTenant !== $tenantId) {
                throw new \RuntimeException('Pagamento não pertence ao tenant ativo.');
            }
        }

        $payment->status = 'paid';
        $payment->paid_at = now();
        $payment->save();

        if ($actor) {
            $this->audit($actor, 'payment_marked_paid', $payment->id, $tenantId);
        }

        return $payment;
    }

    public function issueReceipt(Payment $payment, ?User $actor = null): \App\Models\Receipt
    {
        $tenantId = (string) $payment->tenant_id;
        if ($actor) {
            $actorTenant = $this->resolveTenantId($actor);
            if ($actorTenant !== $tenantId) {
                throw new \RuntimeException('Pagamento não pertence ao tenant ativo.');
            }
        }

        if (($payment->status ?? 'pending') !== 'paid') {
            throw new \RuntimeException('Pagamento precisa estar pago antes de emitir o recibo.');
        }

        $receipt = \App\Models\Receipt::create([
            'tenant_id' => $tenantId,
            'payment_id' => $payment->id,
            'receipt_number' => null,
            'content_hash' => hash('sha256', (string) $payment->id . '|' . $payment->amount),
            'issued_at' => now(),
        ]);

        $payment->receipt_issued = true;
        $payment->save();

        if ($actor) {
            $this->audit($actor, 'receipt_issued', $receipt->id, $tenantId);
        }

        return $receipt;
    }

    public function sendReceipt(Payment $payment, ?User $actor = null): array
    {
        $tenantId = (string) $payment->tenant_id;
        if ($actor) {
            $actorTenant = $this->resolveTenantId($actor);
            if ($actorTenant !== $tenantId) {
                throw new \RuntimeException('Pagamento não pertence ao tenant ativo.');
            }
        }

        if (($payment->status ?? 'pending') !== 'paid') {
            throw new \RuntimeException('Pagamento precisa estar pago antes de enviar o recibo.');
        }

        $receipt = $payment->receipt_issued
            ? \App\Models\Receipt::where('payment_id', $payment->id)->latest('issued_at')->first()
            : $this->issueReceipt($payment, $actor);

        $patient = $payment->patient;
        $email = '';
        if ($patient && $patient->email_enc) {
            try {
                $email = $this->encryption->decryptField(
                    base64_decode($patient->email_enc, true) ?: $patient->email_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
            } catch (\Throwable $e) {
                $email = '';
            }
        }

        $sent = false;
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($email)->send(new PaymentReceiptMail($payment));
                $sent = true;
            } catch (\Throwable $e) {
                $sent = false;
            }
        }

        if ($actor) {
            $this->audit($actor, 'receipt_sent', $payment->id, $tenantId);
        }

        return [
            'sent' => $sent,
            'email' => $email,
            'receipt' => $receipt,
        ];
    }

    public function unissued(?string $tenantId = null): Collection
    {
        $query = Payment::query()->where('receipt_issued', false);
        if ($tenantId) {
            $query->where('tenant_id', $tenantId);
        }
        return $query->orderBy('payment_date', 'desc')->get();
    }

    protected function resolveTenantId(User $user): string
    {
        $tenantId = session('tenant_id') ?? $user->tenant_id;
        if (empty($tenantId)) {
            throw new \RuntimeException('Tenant context is not configured.');
        }
        return (string) $tenantId;
    }

    protected function audit(User $actor, string $action, string $entityId, string $tenantId): void
    {
        try {
            AuditLog::create([
                'tenant_id' => $tenantId,
                'actor_id' => $actor->id,
                'action' => $action,
                'entity' => 'payment',
                'entity_id' => $entityId,
                'ip_hash' => hash('sha256', request()->ip() ?? 'cli'),
                'user_agent' => (string) (request()->userAgent() ?? ''),
                'row_hash' => hash('sha256', $action . '|' . $entityId),
                'at' => now(),
            ]);
        } catch (\Throwable $e) {
            // ignore audit failures to not block main flow
        }
    }
}
