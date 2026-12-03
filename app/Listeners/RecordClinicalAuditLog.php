<?php

namespace App\Listeners;

use App\Events\ClinicalRecordCreated;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class RecordClinicalAuditLog
{
    public function handle(ClinicalRecordCreated $event): void
    {
        $record = $event->record;

        AuditLog::create([
            'tenant_id' => $record->tenant_id,
            'actor_id' => $event->author->id,
            'action' => 'clinical_record_created',
            'entity' => 'clinical_record',
            'entity_id' => $record->id,
            'ip_hash' => hash('sha256', Request::ip() ?? 'cli'),
            'user_agent' => (string) Request::userAgent(),
            'row_hash' => $record->content_hash,
            'at' => now(),
        ]);
    }
}
