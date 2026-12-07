<?php

namespace App\Models;

use App\Services\Security\EnvelopeEncryptionService;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Appointment extends Model
{
    use HasUuids, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'patient_id',
        'professional_id',
        'starts_at',
        'ends_at',
        'modality',
        'status',
        'price',
        'reminder_channel',
        'reminder_sent_at',
        'clinical_record_id',
        'cancellation_reason',
        'cancelled_at',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $appointment) {
            if ($appointment->ends_at !== null && $appointment->starts_at !== null
                && $appointment->ends_at <= $appointment->starts_at) {
                throw new \InvalidArgumentException('ends_at must be after starts_at.');
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professional_id');
    }

    public function clinicalRecord(): BelongsTo
    {
        return $this->belongsTo(ClinicalRecord::class, 'clinical_record_id');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now());
    }

    public function scopeForPeriod($query, $start, $end)
    {
        return $query->whereBetween('starts_at', [$start, $end]);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['cancelled', 'no_show']);
    }

    public function getPatientLabelAttribute(): string
    {
        $patient = $this->patient;
        $code = $patient?->display_code ?? '';

        $initials = '';
        if ($patient && ! empty($patient->name_enc)) {
            try {
                $encryption = app(EnvelopeEncryptionService::class);
                $name = $encryption->decryptField(
                    base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
                $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
                $initials = implode(' ', array_map(
                    static fn (string $part): string => strtoupper(mb_substr($part, 0, 1)) . '.',
                    array_filter($parts)
                ));
            } catch (\Throwable $e) {
                $initials = '';
            }
        }

        $label = trim($initials);
        if ($code !== '') {
            return $label !== '' ? $label . ' (' . $code . ')' : $code;
        }

        return $label !== '' ? $label : 'Paciente';
    }
}