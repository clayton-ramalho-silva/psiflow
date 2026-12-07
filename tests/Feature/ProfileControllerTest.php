<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_info(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => Hash::make('p'), 'role' => 'clinico']);

        $response = $this->actingAs($user)->put(route('profile.info'), [
            'name' => 'Dra Nova',
            'email' => 'nova@e.com',
            'crp_number' => '06/123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Dra Nova', 'email' => 'nova@e.com']);
    }

    public function test_update_password(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => Hash::make('oldpass'), 'role' => 'clinico']);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'oldpass',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);

        $response->assertRedirect();
        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_upload_photo(): void
    {
        Storage::fake('public');
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $user = User::create(['tenant_id' => $tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => Hash::make('p'), 'role' => 'clinico']);

        $file = UploadedFile::fake()->image('photo.jpg');

        $response = $this->actingAs($user)->post(route('profile.photo'), [
            'photo' => $file,
        ]);

        $response->assertRedirect();
        $this->assertNotNull($user->fresh()->photo_path);
    }
}
