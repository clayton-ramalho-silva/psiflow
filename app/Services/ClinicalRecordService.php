<?php

namespace App\Services;

use App\Events\ClinicalRecordCreated;
use App\Models\AuditLog;
use App\Models\ClinicalRecord;
use App\Models\Patient;
use App\Models\User;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;

class ClinicalRecordService
{
    public function __construct(protected EnvelopeEncryptionService $encryption, protected ?PaymentService $payments = null)
    {
    }

    public function addEvolution(Patient $patient, array $data, User $author): ClinicalRecord
    {
        $plaintext = (string) ($data['content'] ?? '');

        $contentHash = hash('sha256', $plaintext);

        $last = ClinicalRecord::where('patient_id', $patient->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $prevHash = $last?->content_hash ?? str_repeat('0', 64);

        $recordId = (string) Str::uuid();

        $encrypted = $this->encryption->encryptField(
            $plaintext,
            (string) $patient->tenant_id,
            'clinical_records',
            $recordId
        );

        $record = ClinicalRecord::create([
            'id' => $recordId,
            'tenant_id' => $patient->tenant_id,
            'patient_id' => $patient->id,
            'author_id' => $author->id,
            'version' => 1,
            'session_date' => $data['session_date'] ?? now()->toDateString(),
            'kind' => $data['kind'] ?? 'evolucao',
            'content_enc' => base64_encode($encrypted['blob']),
            'content_hash' => $contentHash,
            'prev_hash' => $prevHash,
            'key_version' => $this->encryption->getKeyVersion(),
        ]);

        if (! empty($data['appointment_id'])) {
            \App\Models\Appointment::where('id', $data['appointment_id'])
                ->update(['clinical_record_id' => $record->id]);

            $appointment = \App\Models\Appointment::find($data['appointment_id']);
            if ($appointment && $appointment->price !== null) {
                $payments = $this->payments ?? app(PaymentService::class);
                $payments->create([
                    'patient_id' => $patient->id,
                    'amount' => $appointment->price,
                    'payment_date' => $data['session_date'] ?? $appointment->starts_at?->toDateString() ?? now()->toDateString(),
                    'payer_type' => 'titular',
                    'clinical_record_id' => $record->id,
                ], $author);
            }
        }

        Event::dispatch(new ClinicalRecordCreated($record, $author));

        return $record;
    }

    public function addCorrection(ClinicalRecord $originalRecord, string $correctionText, User $author): ClinicalRecord
    {
        $patient = $originalRecord->patient;

        $plaintext = $correctionText;
        $contentHash = hash('sha256', $plaintext);

        $last = ClinicalRecord::where('patient_id', $originalRecord->patient_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $prevHash = $last?->content_hash ?? str_repeat('0', 64);

        $recordId = (string) Str::uuid();

        $encrypted = $this->encryption->encryptField(
            $plaintext,
            (string) $originalRecord->tenant_id,
            'clinical_records',
            $recordId
        );

        $record = ClinicalRecord::create([
            'id' => $recordId,
            'tenant_id' => $originalRecord->tenant_id,
            'patient_id' => $originalRecord->patient_id,
            'author_id' => $author->id,
            'version' => $originalRecord->version + 1,
            'supersedes_id' => $originalRecord->id,
            'session_date' => now()->toDateString(),
            'kind' => $originalRecord->kind,
            'content_enc' => base64_encode($encrypted['blob']),
            'content_hash' => $contentHash,
            'prev_hash' => $prevHash,
            'key_version' => $this->encryption->getKeyVersion(),
        ]);

        Event::dispatch(new ClinicalRecordCreated($record, $author));

        return $record;
    }

    public function exportPatientRecord(Patient $patient): string
    {
        $records = ClinicalRecord::where('patient_id', $patient->id)
            ->orderBy('created_at')
            ->get();

        $lines = [];
        foreach ($records as $record) {
            $content = $this->encryption->decryptField(
                base64_decode($record->content_enc, true),
                (string) $record->tenant_id,
                'clinical_records',
                (string) $record->id
            );
            $lines[] = sprintf(
                '[%s] %s: %s',
                $record->session_date?->format('Y-m-d'),
                $record->kind,
                $content
            );
        }

        $html = '<h1>Prontuário Oficial</h1><pre>' . e(implode("\n", $lines)) . '</pre>';

        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);
        $output = $pdf->output();

        $deliveryHash = hash('sha256', $output);

        AuditLog::create([
            'tenant_id' => $patient->tenant_id,
            'actor_id' => auth()->id() ?? $records->first()?->author_id,
            'action' => 'export_patient_record',
            'entity' => 'patient',
            'entity_id' => $patient->id,
            'ip_hash' => hash('sha256', request()->ip() ?? 'cli'),
            'user_agent' => (string) request()->userAgent(),
            'row_hash' => $deliveryHash,
            'at' => now(),
        ]);

        $path = storage_path('app/exports/patient-' . $patient->id . '.pdf');
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }
        file_put_contents($path, $output);

        return $path;
    }
}
