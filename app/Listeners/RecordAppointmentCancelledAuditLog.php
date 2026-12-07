<?php

namespace App\Listeners;

use App\Events\AppointmentCancelled;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class RecordAppointmentCancelledAuditLog
{
    public function handle(AppointmentCancelled $event): void
    {
        $appointment = $event->appointment;

        try {
            AuditLog::create([
                'tenant_id' => $appointment->tenant_id,
                'actor_id' => $event->actor->id,
                'action' => 'appointment_cancelled',
                'entity' => 'appointment',
                'entity_id' => $appointment->id,
                'ip_hash' => hash('sha256', Request::ip() ?? 'cli'),
                'user_agent' => (string) Request::userAgent(),
                'row_hash' => hash('sha256', 'appointment_cancelled|' . $appointment->id),
                'at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Não bloquear fluxo principal.
        }
    }
}