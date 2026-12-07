<?php

namespace Tests\Feature;

use App\Models\ProfessionalProfile;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_and_update_profile(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico', 'crp_number' => '06/123']);
        $this->actingAs($user)->withSession(['tenant_id' => $tenant->id]);

        $show = $this->getJson('/carreira/profile');
        $show->assertOk();

        $update = $this->putJson('/carreira/profile', [
            'approach' => 'TCC',
            'crp_number' => 'CRP 06/123',
            'bio' => 'Bio teste',
            'whatsapp' => '11999999999',
            'instagram' => '@teste',
            'calculated_session_price' => 150.50,
        ]);
        $update->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('professional_profiles', ['tenant_id' => $tenant->id, 'approach' => 'TCC']);
    }

    public function test_public_profile(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico']);
        $profile = ProfessionalProfile::create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'slug' => 'dra-teste-1234',
            'approach' => 'TCC',
            'crp_number' => 'CRP 06/123',
            'bio' => 'Bio',
            'whatsapp' => '11999999999',
            'instagram' => '@teste',
        ]);

        $res = $this->get('/profissional/' . $profile->slug);
        $res->assertOk();
    }
}
