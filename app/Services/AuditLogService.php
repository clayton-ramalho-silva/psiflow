<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogService
{
    public function log(
        ?User $actor,
        string $action,
        string $entity,
        ?string $entityId,
        ?string $tenantId = null,
        array $metadata = []
    ): AuditLog {
        $last = AuditLog::orderByDesc('id')->first();
        $prevHash = $last?->row_hash ?? str_repeat('0', 64);

        $timestamp = now()->toDateTimeString();
        $actorId = $actor?->id ?? '';

        $rowHash = hash('sha256', $prevHash . $actorId . $action . $entity . ($entityId ?? '') . $timestamp);

        return AuditLog::create([
            'tenant_id' => $tenantId ?? ($actor?->tenant_id),
            'actor_id' => $actorId ?: null,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId ?? '00000000-0000-0000-0000-000000000000',
            'ip_hash' => hash('sha256', request()->ip() ?? 'cli'),
            'user_agent' => (string) (request()->userAgent() ?? ''),
            'row_hash' => $rowHash,
            'at' => now(),
        ]);
    }

    public function verifyChain(): bool
    {
        $logs = AuditLog::orderBy('id')->get();
        $prev = str_repeat('0', 64);

        foreach ($logs as $log) {
            $expected = hash('sha256', $prev . $log->actor_id . $log->action . $log->entity . $log->entity_id . $log->at->toDateTimeString());
            if (! hash_equals($expected, $log->row_hash)) {
                return false;
            }
            $prev = $log->row_hash;
        }

        return true;
    }
}
