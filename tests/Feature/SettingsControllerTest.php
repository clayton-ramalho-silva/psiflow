<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SettingsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_view_and_update_settings(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        $this->actingAs($super)->get(route('superadmin.settings'))->assertOk();
        $this->actingAs($super)->put(route('superadmin.settings.update'), [
            'inactivity_timeout' => 30,
            'app_name' => 'PsiFlow Test',
        ])->assertRedirect(route('superadmin.settings'));
        $this->assertDatabaseHas('settings', ['key' => 'session.inactivity_timeout', 'value' => '30']);
    }
}
