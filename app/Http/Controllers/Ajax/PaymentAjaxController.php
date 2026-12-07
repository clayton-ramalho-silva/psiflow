<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaymentAjaxController extends Controller
{
    public function __construct(protected PaymentService $payments)
    {
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'patient_id' => ['nullable', 'uuid'],
            'receipt_issued' => ['nullable', 'boolean'],
        ]);

        $from = isset($validated['from']) ? Carbon::parse($validated['from'])->startOfDay() : now()->startOfMonth();
        $to = isset($validated['to']) ? Carbon::parse($validated['to'])->endOfDay() : now()->endOfMonth();

        $filters = array_filter([
            'tenant_id' => session('tenant_id') ?? $request->user()?->tenant_id,
            'patient_id' => $validated['patient_id'] ?? null,
            'receipt_issued' => array_key_exists('receipt_issued', $validated) ? (bool) $validated['receipt_issued'] : null,
        ], fn ($v) => $v !== null);

        $items = $this->payments->listForPeriod($from, $to, $filters);

        return response()->json([
            'success' => true,
            'data' => $items->map(fn (Payment $p) => $this->serialize($p))->values(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'uuid'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payer_type' => ['nullable', 'in:titular,dependente'],
            'payer_name' => ['nullable', 'string'],
            'payer_cpf' => ['nullable', 'string'],
            'beneficiary_cpf' => ['nullable', 'string'],
            'clinical_record_id' => ['nullable', 'uuid'],
            'receipt_issued' => ['nullable', 'boolean'],
        ]);

        try {
            $payment = $this->payments->create($validated, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'payment' => $this->serialize($payment),
        ], 201);
    }

    public function show(Payment $payment)
    {
        return response()->json([
            'success' => true,
            'payment' => $this->serialize($payment),
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'patient_id' => ['nullable', 'uuid'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payer_type' => ['nullable', 'in:titular,dependente'],
            'payer_name' => ['nullable', 'string'],
            'payer_cpf' => ['nullable', 'string'],
            'beneficiary_cpf' => ['nullable', 'string'],
            'clinical_record_id' => ['nullable', 'uuid'],
            'receipt_issued' => ['nullable', 'boolean'],
        ]);

        try {
            $payment = $this->payments->update($payment, $validated, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'payment' => $this->serialize($payment),
        ]);
    }

    public function markPaid(Request $request, Payment $payment)
    {
        try {
            $payment = $this->payments->markPaid($payment, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'payment' => $this->serialize($payment),
        ]);
    }

    public function issueReceipt(Request $request, Payment $payment)
    {
        try {
            $receipt = $this->payments->issueReceipt($payment, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'receipt' => [
                'id' => (string) $receipt->id,
                'payment_id' => (string) $receipt->payment_id,
                'issued_at' => $receipt->issued_at?->toIso8601String(),
            ],
            'payment' => $this->serialize($payment->fresh()),
        ]);
    }

    public function sendReceipt(Request $request, Payment $payment)
    {
        try {
            $result = $this->payments->sendReceipt($payment, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'sent' => $result['sent'],
            'email' => $result['email'],
            'receipt' => $result['receipt'] ? [
                'id' => (string) $result['receipt']->id,
                'issued_at' => $result['receipt']->issued_at?->toIso8601String(),
            ] : null,
            'payment' => $this->serialize($payment->fresh()),
        ]);
    }

    public function destroy(Request $request, Payment $payment)
    {
        try {
            $payment->delete();
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['success' => true]);
    }

    protected function serialize(Payment $payment): array
    {
        return [
            'id' => (string) $payment->id,
            'tenant_id' => (string) $payment->tenant_id,
            'patient_id' => (string) $payment->patient_id,
            'clinical_record_id' => $payment->clinical_record_id,
            'amount' => $payment->amount,
            'payment_date' => $payment->payment_date?->toDateString(),
            'payer_type' => $payment->payer_type,
            'status' => $payment->status,
            'paid_at' => $payment->paid_at?->toIso8601String(),
            'receipt_issued' => (bool) $payment->receipt_issued,
            'created_at' => $payment->created_at?->toIso8601String(),
        ];
    }
}
