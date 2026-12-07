<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::create(['name' => 'C', 'profile_type' => 'psicologa', 'plan' => 'semente']);
        $this->user = User::create(['tenant_id' => $this->tenant->id, 'name' => 'Dra', 'email' => 'dra@e.com', 'password' => 'p', 'role' => 'clinico', 'crp_number' => '06/12345']);
        $this->actingAs($this->user)->withSession(['tenant_id' => $this->tenant->id]);
        $this->patient = Patient::create(['tenant_id' => $this->tenant->id, 'display_code' => 'P', 'name_enc' => 'enc', 'cpf_enc' => 'enc', 'cpf_bidx' => 'b', 'birth_year' => 1990, 'key_version' => 1]);
    }

    public function test_store_contract(): void
    {
        $res = $this->postJson('/patients/' . $this->patient->id . '/documents/contract', []);
        $res->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('documents', ['patient_id' => $this->patient->id, 'type' => 'contrato_online']);
    }

    public function test_store_cfp_document(): void
    {
        $res = $this->postJson('/patients/' . $this->patient->id . '/documents', [
            'type' => 'atestado',
            'content' => 'Atestado de comparecimento',
            'devolutiva_realizada' => true,
        ]);
        $res->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('documents', ['patient_id' => $this->patient->id, 'type' => 'atestado']);
    }

    public function test_index_lists_documents(): void
    {
        $doc = Document::create([
            'tenant_id' => $this->tenant->id,
            'patient_id' => $this->patient->id,
            'author_id' => $this->user->id,
            'type' => 'declaracao',
            'title' => 'Declaração',
            'content_enc' => base64_encode('pdf'),
            'devolutiva_realizada' => true,
            'key_version' => 1,
        ]);
        $res = $this->getJson('/patients/' . $this->patient->id . '/documents');
        $res->assertOk();
        $this->assertCount(1, $res->json());
    }

    public function test_download_document(): void
    {
        Storage::fake('local');
        $doc = Document::create([
            'tenant_id' => $this->tenant->id,
            'patient_id' => $this->patient->id,
            'author_id' => $this->user->id,
            'type' => 'declaracao',
            'title' => 'Declaração',
            'content_enc' => base64_encode('pdf'),
            'devolutiva_realizada' => true,
            'key_version' => 1,
        ]);
        Storage::disk('local')->put('documents/' . $doc->id . '.pdf', 'pdf');
        $res = $this->get('/documents/' . $doc->id . '/download');
        $res->assertOk();
    }

    public function test_accept_document(): void
    {
        $doc = Document::create([
            'tenant_id' => $this->tenant->id,
            'patient_id' => $this->patient->id,
            'author_id' => $this->user->id,
            'type' => 'declaracao',
            'title' => 'Declaração',
            'content_enc' => base64_encode('pdf'),
            'devolutiva_realizada' => true,
            'key_version' => 1,
        ]);
        $res = $this->postJson('/documents/' . $doc->id . '/accept');
        $res->assertOk()->assertJson(['success' => true]);
        $this->assertNotNull($doc->fresh()->accepted_at);
    }
}
