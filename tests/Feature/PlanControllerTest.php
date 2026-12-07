<?php
namespace Tests\Feature;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class PlanControllerTest extends TestCase
{
    use RefreshDatabase;
    public function test_superadmin_can_create_plan(): void
    {
        $super = User::create(['tenant_id' => null, 'name' => 'Super', 'email' => 'super@e.com', 'password' => Hash::make('p'), 'role' => 'superadmin']);
        $response = $this->actingAs($super)->post(route('superadmin.plans.store'), [
            'name' => 'Plano Teste',
            'slug' => 'teste',
            'price' => 10.50,
            'max_patients' => 5,
            'is_active' => 1,
        ]);
        $response->assertRedirect(route('superadmin.plans.index'));
        $this->assertDatabaseHas('plans', ['slug' => 'teste']);
    }
    public function test_non_superadmin_forbidden(): void
    {
        $tenant = \App\Models\Tenant::create(['name'=>'C','profile_type'=>'psicologa','plan'=>'semente']);
        $user = User::create(['tenant_id'=>$tenant->id,'name'=>'Dra','email'=>'dra@e.com','password'=>Hash::make('p'),'role'=>'clinico']);
        $this->actingAs($user)->get(route('superadmin.plans.index'))->assertForbidden();
    }
}
