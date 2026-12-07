<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\PrivateNote;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivateNotePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_note_only_author_can_view(): void
    {
        $tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $author = User::create(['tenant_id' => $tenant->id, 'name' => 'A', 'email' => 'a@e.com', 'password' => 'p', 'role' => 'clinico']);
        $other = User::create(['tenant_id' => $tenant->id, 'name' => 'B', 'email' => 'b@e.com', 'password' => 'p', 'role' => 'clinico']);
        $patient = Patient::create(['tenant_id' => $tenant->id, 'display_code' => 'P', 'name_enc' => 'e', 'cpf_enc' => 'e', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);

        $note = PrivateNote::create([
            'tenant_id' => $tenant->id,
            'patient_id' => $patient->id,
            'author_id' => $author->id,
            'content_enc' => base64_encode('secret'),
            'key_version' => 1,
        ]);

        $this->assertTrue($author->can('view', $note));
        $this->assertFalse($other->can('view', $note));
    }
}
