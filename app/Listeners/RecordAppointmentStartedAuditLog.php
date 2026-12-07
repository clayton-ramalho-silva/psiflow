<?php

namespace App\Listeners;

use App\Events\AppointmentStarted;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class RecordAppointmentStartedAuditLog
{
    public function handle(AppointmentStarted $event): void
    {
        $appointment = $event->appointment;

        try {
            AuditLog::create([
                'tenant_id' => $appointment->tenant_id,
                'actor_id' => $event->actor->id,
                'action' => 'appointment_started',
                'entity' => 'appointment',
                'entity_id' => $appointment->id,
                'ip_hash' => hash('sha256', Request::ip() ?? 'cli'),
                'user_agent' => (string) Request::userAgent(),
                'row_hash' => hash('sha256', 'appointment_started|' . $appointment->id),
                'at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Não bloquear fluxo principal.
        }
    }
}