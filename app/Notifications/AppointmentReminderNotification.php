<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appointment = $this->appointment;
        $date = $appointment->starts_at?->format('d/m/Y') ?? '';
        $time = $appointment->starts_at?->format('H:i') ?? '';

        $firstName = $this->patientFirstName();

        return (new MailMessage())
            ->subject('Confirmação de compromisso')
            ->greeting('Olá ' . $firstName . ',')
            ->line('confirmamos seu compromisso agendado para ' . $date . ' às ' . $time . '.')
            ->salutation('Atenciosamente');
    }

    protected function patientFirstName(): string
    {
        $patient = $this->appointment->patient;
        if (! $patient || empty($patient->name_enc)) {
            return '';
        }

        try {
            $encryption = app(EnvelopeEncryptionService::class);
            $name = $encryption->decryptField(
                base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                (string) $patient->tenant_id,
                'patients',
                (string) $patient->id
            );
            $parts = preg_split('/\\s+/', trim((string) $name)) ?: [];

            return $parts ? (string) $parts[0] : '';
        } catch (\Throwable $e) {
            return '';
        }
    }
}