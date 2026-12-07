<?php

namespace Tests\Unit;

use App\Services\Security\EnvelopeEncryptionService;
use PHPUnit\Framework\TestCase;

class EnvelopeEncryptionServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        EnvelopeEncryptionService::clearDekCache();
        parent::tearDown();
    }

    public function test_encrypt_decrypt_roundtrip(): void
    {
        $service = new EnvelopeEncryptionService();
        $tenantId = 'tenant-1';
        $table = 'patients';
        $recordId = 'record-1';

        $encrypted = $service->encryptField('segredo clínico', $tenantId, $table, $recordId);
        $this->assertIsArray($encrypted);
        $this->assertArrayHasKey('blob', $encrypted);

        $decrypted = $service->decryptField($encrypted, $tenantId, $table, $recordId);
        $this->assertSame('segredo clínico', $decrypted);
    }

    public function test_decrypt_fails_on_tampered_aad(): void
    {
        $service = new EnvelopeEncryptionService();
        $tenantId = 'tenant-1';
        $encrypted = $service->encryptField('segredo', $tenantId, 'patients', 'record-1');

        $this->expectException(\RuntimeException::class);
        $service->decryptField($encrypted, $tenantId, 'patients', 'record-2');
    }

    public function test_blind_index_is_deterministic_and_cpf_cleaned(): void
    {
        $service = new EnvelopeEncryptionService();
        $tenantId = 'tenant-1';

        $a = $service->generateBlindIndex('123.456.789-00', $tenantId);
        $b = $service->generateBlindIndex('12345678900', $tenantId);

        $this->assertSame($a, $b);
        $this->assertSame(64, strlen($a));
    }

    public function test_blind_index_differs_by_tenant(): void
    {
        $service = new EnvelopeEncryptionService();
        $a = $service->generateBlindIndex('12345678900', 'tenant-1');
        $b = $service->generateBlindIndex('12345678900', 'tenant-2');

        $this->assertNotSame($a, $b);
    }
}
