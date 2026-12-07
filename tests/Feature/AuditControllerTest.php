<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_view_audit(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        app(AuditLogService::class)->log($super, 'test.action', 'system', null, null);
        $response = $this->actingAs($super)->get(route('superadmin.audit'));
        $response->assertOk();
        $response->assertSee('test.action');
    }
}
