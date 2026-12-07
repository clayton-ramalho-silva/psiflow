<?php

namespace App\Services;

use App\Events\AppointmentCancelled;
use App\Events\AppointmentScheduled;
use App\Events\AppointmentStarted;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\User;
use App\Notifications\AppointmentReminderNotification;
use App\Services\Security\EnvelopeEncryptionService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

class AppointmentService
{
    public function __construct(protected EnvelopeEncryptionService $encryption) {}

    public function create(array $data, User $professional): Appointment
    {
        $tenantId = $this->resolveTenantId($professional);

        $patient = null;
        if (! empty($data['patient_id'])) {
            $patient = Patient::findOrFail($data['patient_id']);
            if ((string) $patient->tenant_id !== (string) $tenantId) {
                throw new \RuntimeException('Paciente não pertence ao tenant ativo.');
            }
        } elseif (($data['status'] ?? 'scheduled') !== 'blocked') {
            throw new \RuntimeException('Paciente é obrigatório para este agendamento.');
        }

        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = Carbon::parse($data['ends_at']);

        if ($endsAt <= $startsAt) {
            throw new \InvalidArgumentException('O horário de término deve ser posterior ao início.');
        }

        if ($this->hasConflict($professional->id, $startsAt, $endsAt)) {
            throw new \RuntimeException('Conflito de horário para o profissional.');
        }

        $appointment = Appointment::create([
            'tenant_id' => $tenantId,
            'patient_id' => $patient?->id,
            'professional_id' => $professional->id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'modality' => $data['modality'] ?? 'presencial',
            'status' => $data['status'] ?? 'scheduled',
            'price' => $data['price'] ?? null,
            'reminder_channel' => $data['reminder_channel'] ?? 'none',
            'notes' => $data['notes'] ?? null,
        ]);

        Event::dispatch(new AppointmentScheduled($appointment, $professional));

        return $appointment;
    }

    public function update(Appointment $appointment, array $data, ?User $actor = null): Appointment
    {
        $actor = $actor ?? $appointment->professional;
        $tenantId = $this->resolveTenantId($actor);

        if ((string) $appointment->tenant_id !== (string) $tenantId) {
            throw new \RuntimeException('Agendamento não pertence ao tenant ativo.');
        }

        if (isset($data['patient_id'])) {
            $patient = Patient::findOrFail($data['patient_id']);
            if ((string) $patient->tenant_id !== (string) $tenantId) {
                throw new \RuntimeException('Paciente não pertence ao tenant ativo.');
            }
            $appointment->patient_id = $patient->id;
        }

        if (isset($data['starts_at'])) {
            $appointment->starts_at = Carbon::parse($data['starts_at']);
        }
        if (isset($data['ends_at'])) {
            $appointment->ends_at = Carbon::parse($data['ends_at']);
        }

        if ($appointment->ends_at <= $appointment->starts_at) {
            throw new \InvalidArgumentException('O horário de término deve ser posterior ao início.');
        }

        $professionalId = $data['professional_id'] ?? $appointment->professional_id;
        if ($this->hasConflict($professionalId, $appointment->starts_at, $appointment->ends_at, $appointment->id)) {
            throw new \RuntimeException('Conflito de horário para o profissional.');
        }

        if (isset($data['professional_id'])) {
            $appointment->professional_id = $data['professional_id'];
        }
        if (array_key_exists('modality', $data)) {
            $appointment->modality = $data['modality'];
        }
        if (array_key_exists('status', $data)) {
            $appointment->status = $data['status'];
        }
        if (array_key_exists('price', $data)) {
            $appointment->price = $data['price'];
        }
        if (array_key_exists('reminder_channel', $data)) {
            $appointment->reminder_channel = $data['reminder_channel'];
        }
        if (array_key_exists('notes', $data)) {
            $appointment->notes = $data['notes'];
        }

        $appointment->save();

        $this->audit($actor, 'appointment_updated', $appointment->id, $tenantId);

        return $appointment;
    }

    public function cancel(Appointment $appointment, ?string $reason = null, ?User $actor = null): Appointment
    {
        $actor = $actor ?? $appointment->professional;
        $tenantId = $this->resolveTenantId($actor);

        if ((string) $appointment->tenant_id !== (string) $tenantId) {
            throw new \RuntimeException('Agendamento não pertence ao tenant ativo.');
        }

        $appointment->status = 'cancelled';
        $appointment->cancellation_reason = $reason;
        $appointment->cancelled_at = now();
        $appointment->save();

        Event::dispatch(new AppointmentCancelled($appointment, $actor));

        return $appointment;
    }

    public function markNoShow(Appointment $appointment, ?User $actor = null): Appointment
    {
        $actor = $actor ?? $appointment->professional;
        $tenantId = $this->resolveTenantId($actor);

        if ((string) $appointment->tenant_id !== (string) $tenantId) {
            throw new \RuntimeException('Agendamento não pertence ao tenant ativo.');
        }

        $appointment->status = 'no_show';
        $appointment->save();

        $this->audit($actor, 'appointment_no_show', $appointment->id, $tenantId);

        return $appointment;
    }

    public function start(Appointment $appointment, User $professional): array
    {
        $tenantId = $this->resolveTenantId($professional);

        if ((string) $appointment->tenant_id !== (string) $tenantId) {
            throw new \RuntimeException('Agendamento não pertence ao tenant ativo.');
        }

        $appointment->status = 'attended';
        $appointment->save();

        Event::dispatch(new AppointmentStarted($appointment, $professional));

        $url = '/prontuario/'.$appointment->patient_id.'?appointment='.$appointment->id;

        return [
            'status' => $appointment->status,
            'url' => $url,
            'appointment' => $appointment,
        ];
    }

    public function listForPeriod(Carbon $from, Carbon $to, array $filters = []): Collection
    {
        $query = Appointment::query()
            ->whereBetween('starts_at', [$from, $to]);

        if (! empty($filters['modality'])) {
            $query->where('modality', $filters['modality']);
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['professional_id'])) {
            $query->where('professional_id', $filters['professional_id']);
        }
        if (! empty($filters['patient_id'])) {
            $query->where('patient_id', $filters['patient_id']);
        }

        return $query->orderBy('starts_at')->get();
    }

    public function hasConflict(string $professionalId, $startsAt, $endsAt, ?string $ignoreId = null): bool
    {
        $startsAt = $startsAt instanceof Carbon ? $startsAt : Carbon::parse($startsAt);
        $endsAt = $endsAt instanceof Carbon ? $endsAt : Carbon::parse($endsAt);

        $query = Appointment::query()
            ->where('professional_id', $professionalId)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    public function whatsappWebUrl(Appointment $appointment): ?string
    {
        $patient = $appointment->patient;
        if (! $patient) {
            return null;
        }

        $phone = '';
        try {
            $phone = $this->encryption->decryptField(
                base64_decode($patient->phone_enc, true) ?: $patient->phone_enc,
                (string) $patient->tenant_id,
                'patients',
                (string) $patient->id
            );
        } catch (\Throwable $e) {
            $phone = '';
        }

        $digits = preg_replace('/\D/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }

        // Garante código do país (Brasil) quando ausente.
        if (strlen($digits) <= 11) {
            $digits = '55'.$digits;
        }

        $message = sprintf(
            'Olá, confirmamos seu compromisso agendado para %s às %s.',
            $appointment->starts_at->format('d/m/Y'),
            $appointment->starts_at->format('H:i')
        );

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }

    public function sendReminder(Appointment $appointment, string $channel, ?User $actor = null): array
    {
        $actor = $actor ?? $appointment->professional;
        $tenantId = $this->resolveTenantId($actor);

        if ((string) $appointment->tenant_id !== (string) $tenantId) {
            throw new \RuntimeException('Agendamento não pertence ao tenant ativo.');
        }

        $result = [
            'email' => false,
            'whatsapp_url' => null,
        ];

        if (in_array($channel, ['email', 'both'], true)) {
            $email = $this->patientEmail($appointment);
            if ($email !== null && $email !== '') {
                Notification::route('mail', $email)
                    ->notify(new AppointmentReminderNotification($appointment));
                $result['email'] = true;
            } else {
                $result['email'] = false;
            }
        }

        if (in_array($channel, ['whatsapp', 'both'], true)) {
            $result['whatsapp_url'] = $this->whatsappWebUrl($appointment);
        }

        $appointment->reminder_channel = $channel;
        $appointment->reminder_sent_at = now();
        $appointment->save();

        $this->audit($actor, 'appointment_reminder_sent', $appointment->id, $tenantId);

        return $result;
    }

    protected function patientEmail(Appointment $appointment): ?string
    {
        $patient = $appointment->patient;
        if (! $patient || empty($patient->email_enc)) {
            return null;
        }

        try {
            $email = $this->encryption->decryptField(
                base64_decode($patient->email_enc, true) ?: $patient->email_enc,
                (string) $patient->tenant_id,
                'patients',
                (string) $patient->id
            );

            return trim($email) !== '' ? trim($email) : null;
        } catch (\Throwable $e) {
            return null;
        }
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
                'entity' => 'appointment',
                'entity_id' => $entityId,
                'ip_hash' => hash('sha256', request()->ip() ?? 'cli'),
                'user_agent' => (string) (request()->userAgent() ?? ''),
                'row_hash' => hash('sha256', $action.'|'.$entityId),
                'at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Não bloquear fluxo principal por falha de auditoria em testes/CLI.
        }
    }
}
