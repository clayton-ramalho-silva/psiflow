<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_log_chain_and_immutability(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico']);
        session(['tenant_id' => $tenant->id]);

        $service = app(AuditLogService::class);
        $service->log($user, 'read', 'patients', '11111111-1111-1111-1111-111111111111', $tenant->id);
        $service->log($user, 'write', 'patients', '11111111-1111-1111-1111-111111111111', $tenant->id);

        $this->assertTrue($service->verifyChain());

        $log = AuditLog::first();
        $this->expectException(\RuntimeException::class);
        $log->update(['action' => 'x']);
    }
}
