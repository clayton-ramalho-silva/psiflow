<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_view_security(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        $response = $this->actingAs($super)->get(route('superadmin.security'));
        $response->assertOk();
    }
}
