<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperAdminTenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_create_tenant(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        $response = $this->actingAs($super)->post(route('superadmin.tenants.store'), [
            'name' => 'Clínica X',
            'profile_type' => 'psicanalista',
            'plan' => 'semente',
            'admin_name' => 'Analista',
            'admin_email' => 'analista@e.com',
            'admin_password' => 'password123',
        ]);
        $response->assertRedirect(route('superadmin.tenants.index'));
        $this->assertDatabaseHas('tenants', ['name' => 'Clínica X', 'profile_type' => 'psicanalista']);
        $this->assertDatabaseHas('users', ['email' => 'analista@e.com']);
    }

    public function test_superadmin_can_update_tenant(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);

        $response = $this->actingAs($super)->put(route('superadmin.tenants.update', $tenant), [
            'name' => 'C2',
            'profile_type' => 'psicanalista',
            'plan' => 'semente',
        ]);

        $response->assertRedirect(route('superadmin.tenants.index'));
        $this->assertDatabaseHas('tenants', ['id' => $tenant->id, 'name' => 'C2']);
    }

    public function test_superadmin_can_delete_tenant(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);

        $response = $this->actingAs($super)->delete(route('superadmin.tenants.destroy', $tenant));

        $response->assertRedirect(route('superadmin.tenants.index'));
        $this->assertDatabaseMissing('tenants', ['id' => $tenant->id]);
    }

    public function test_non_superadmin_forbidden(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => Hash::make('p'), 'role' => 'clinico']);
        $this->actingAs($user)->get(route('superadmin.tenants.index'))->assertForbidden();
    }
}
