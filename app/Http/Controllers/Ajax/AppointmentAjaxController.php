<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AppointmentAjaxController extends Controller
{
    public function __construct(protected AppointmentService $appointments)
    {
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'modality' => ['nullable', 'in:presencial,online'],
            'status' => ['nullable', 'in:scheduled,confirmed,attended,cancelled,no_show,blocked'],
            'professional_id' => ['nullable', 'uuid'],
            'patient_id' => ['nullable', 'uuid'],
        ]);

        $from = isset($validated['from']) ? Carbon::parse($validated['from'])->startOfDay() : now()->startOfWeek();
        $to = isset($validated['to']) ? Carbon::parse($validated['to'])->endOfDay() : now()->endOfWeek();

        $filters = array_filter([
            'modality' => $validated['modality'] ?? null,
            'status' => $validated['status'] ?? null,
            'professional_id' => $validated['professional_id'] ?? null,
            'patient_id' => $validated['patient_id'] ?? null,
        ], fn ($v) => $v !== null);

        $items = $this->appointments->listForPeriod($from, $to, $filters);

        return response()->json([
            'success' => true,
            'data' => $items->map(fn (Appointment $a) => $this->serialize($a))->values(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['nullable', 'uuid'],
            'date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'modality' => ['nullable', 'in:presencial,online'],
            'status' => ['nullable', 'in:scheduled,confirmed,attended,cancelled,no_show,blocked'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'reminder_channel' => ['nullable', 'in:none,email,whatsapp,both'],
            'notes' => ['nullable', 'string'],
        ]);

        [$startsAt, $endsAt] = $this->resolveTimes($validated);

        $data = array_merge($validated, [
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);

        try {
            $appointment = $this->appointments->create($data, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'appointment' => $this->serialize($appointment),
        ], 201);
    }

    public function show(Appointment $appointment)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $appointment);

        return response()->json([
            'success' => true,
            'appointment' => $this->serialize($appointment),
        ]);
    }

    public function update(Request $request, Appointment $appointment)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $appointment);

        $validated = $request->validate([
            'patient_id' => ['nullable', 'uuid'],
            'date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'modality' => ['nullable', 'in:presencial,online'],
            'status' => ['nullable', 'in:scheduled,confirmed,attended,cancelled,no_show,blocked'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'reminder_channel' => ['nullable', 'in:none,email,whatsapp,both'],
            'notes' => ['nullable', 'string'],
            'professional_id' => ['nullable', 'uuid'],
        ]);

        $data = $validated;
        if (isset($validated['date']) || isset($validated['start_time']) || isset($validated['end_time'])
            || isset($validated['starts_at']) || isset($validated['ends_at'])) {
            [$startsAt, $endsAt] = $this->resolveTimes($validated, false);
            if ($startsAt !== null) {
                $data['starts_at'] = $startsAt;
            }
            if ($endsAt !== null) {
                $data['ends_at'] = $endsAt;
            }
        }

        try {
            $appointment = $this->appointments->update($appointment, $data, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'appointment' => $this->serialize($appointment),
        ]);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        \Illuminate\Support\Facades\Gate::authorize('delete', $appointment);

        $validated = $request->validate([
            'reason' => ['nullable', 'string'],
        ]);

        try {
            $appointment = $this->appointments->cancel($appointment, $validated['reason'] ?? null, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'appointment' => $this->serialize($appointment),
        ]);
    }

    public function start(Request $request, Appointment $appointment)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $appointment);

        try {
            $result = $this->appointments->start($appointment, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'status' => $result['status'],
            'url' => $result['url'],
            'appointment' => $this->serialize($result['appointment']),
        ]);
    }

    public function noShow(Request $request, Appointment $appointment)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $appointment);

        try {
            $appointment = $this->appointments->markNoShow($appointment, $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'appointment' => $this->serialize($appointment),
        ]);
    }

    public function reminder(Request $request, Appointment $appointment)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $appointment);

        $validated = $request->validate([
            'channel' => ['required', 'in:none,email,whatsapp,both'],
        ]);

        try {
            $result = $this->appointments->sendReminder($appointment, $validated['channel'], $request->user());
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'email' => $result['email'],
            'whatsapp_url' => $result['whatsapp_url'],
            'appointment' => $this->serialize($appointment->fresh()),
        ]);
    }

    protected function resolveTimes(array $validated, bool $required = true): array
    {
        $date = $validated['date'] ?? null;
        $startTime = $validated['start_time'] ?? null;
        $endTime = $validated['end_time'] ?? null;

        $startsAt = $validated['starts_at'] ?? null;
        $endsAt = $validated['ends_at'] ?? null;

        if ($startsAt === null && $date && $startTime) {
            $startsAt = Carbon::parse($date . ' ' . $startTime);
        }
        if ($endsAt === null && $date && $endTime) {
            $endsAt = Carbon::parse($date . ' ' . $endTime);
        }

        if ($required && ($startsAt === null || $endsAt === null)) {
            throw new \InvalidArgumentException('Informe starts_at/ends_at ou date + start_time/end_time.');
        }

        return [$startsAt, $endsAt];
    }

    protected function serialize(Appointment $appointment): array
    {
        return [
            'id' => (string) $appointment->id,
            'patient_id' => (string) $appointment->patient_id,
            'patient_label' => $appointment->patient_label,
            'professional_id' => (string) $appointment->professional_id,
            'starts_at' => $appointment->starts_at?->toIso8601String(),
            'ends_at' => $appointment->ends_at?->toIso8601String(),
            'modality' => $appointment->modality,
            'status' => $appointment->status,
            'price' => $appointment->price,
            'reminder_channel' => $appointment->reminder_channel,
            'reminder_sent_at' => $appointment->reminder_sent_at?->toIso8601String(),
            'clinical_record_id' => $appointment->clinical_record_id,
            'notes' => $appointment->notes,
        ];
    }
}