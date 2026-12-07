<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientAjaxController extends Controller
{
    public function __construct(protected EnvelopeEncryptionService $encryption)
    {
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('query', ''));

        $patients = Patient::all();

        $results = [];
        foreach ($patients as $patient) {
            $name = '';
            try {
                $name = $this->encryption->decryptField(
                    base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
            } catch (\Throwable $e) {
                $name = '';
            }

            if ($query !== '' && stripos($name, $query) === false && stripos($patient->display_code, $query) === false) {
                continue;
            }

            $results[] = [
                'id' => $patient->id,
                'display_code' => $patient->display_code,
                'name' => $name !== '' ? $name : $patient->display_code,
            ];

            if (count($results) >= 20) {
                break;
            }
        }

        return response()->json($results);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_year' => ['required', 'integer', 'min:1920', 'max:' . (int) date('Y')],
            'cpf' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_minor' => ['nullable', 'boolean'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_cpf' => ['nullable', 'string', 'max:20'],
            'guardian_relation' => ['nullable', 'string', 'max:50'],
            'legal_basis' => ['nullable', 'in:tutela,consentimento'],
        ]);

        $tenantId = session('tenant_id') ?? (auth()->user()->tenant_id ?? null);
        if (empty($tenantId)) {
            return response()->json(['success' => false, 'message' => 'Tenant context is not configured.'], 403);
        }

        $displayCode = 'P-' . str_pad((string) (Patient::count() + 1), 4, '0', STR_PAD_LEFT);

        $patient = Patient::create([
            'tenant_id' => $tenantId,
            'display_code' => $displayCode,
            'name_enc' => '',
            'cpf_enc' => '',
            'cpf_bidx' => '',
            'email_enc' => '',
            'phone_enc' => '',
            'address_enc' => '',
            'birth_year' => (int) $validated['birth_year'],
            'is_minor' => (bool) ($validated['is_minor'] ?? false),
            'guardian_name_enc' => null,
            'guardian_cpf_enc' => null,
            'guardian_relation' => $validated['guardian_relation'] ?? null,
            'legal_basis' => $validated['legal_basis'] ?? 'tutela',
            'key_version' => 1,
        ]);

        $id = (string) $patient->id;

        $nameEnc = $this->encryption->encryptField($validated['name'], $tenantId, 'patients', $id);
        $cpf = trim((string) ($validated['cpf'] ?? ''));
        $cpfEnc = $this->encryption->encryptField($cpf, $tenantId, 'patients', $id);
        $cpfBidx = $cpf !== '' ? $this->encryption->generateBlindIndex($cpf, $tenantId) : '';

        $email = trim((string) ($validated['email'] ?? ''));
        $emailEnc = $this->encryption->encryptField($email, $tenantId, 'patients', $id);
        $phone = trim((string) ($validated['phone'] ?? ''));
        $phoneEnc = $this->encryption->encryptField($phone, $tenantId, 'patients', $id);
        $address = trim((string) ($validated['address'] ?? ''));
        $addressEnc = $this->encryption->encryptField($address, $tenantId, 'patients', $id);

        $guardianEnc = null;
        if (! empty($validated['is_minor']) && ! empty($validated['guardian_name'])) {
            $guardianEnc = $this->encryption->encryptField($validated['guardian_name'], $tenantId, 'patients', $id);
        }
        $guardianCpf = trim((string) ($validated['guardian_cpf'] ?? ''));
        $guardianCpfEnc = $guardianCpf !== '' ? $this->encryption->encryptField($guardianCpf, $tenantId, 'patients', $id) : null;

        $patient->update([
            'name_enc' => base64_encode($nameEnc['blob']),
            'cpf_enc' => base64_encode($cpfEnc['blob']),
            'cpf_bidx' => $cpfBidx,
            'email_enc' => base64_encode($emailEnc['blob']),
            'phone_enc' => base64_encode($phoneEnc['blob']),
            'address_enc' => base64_encode($addressEnc['blob']),
            'guardian_name_enc' => $guardianEnc ? base64_encode($guardianEnc['blob']) : null,
            'guardian_cpf_enc' => $guardianCpfEnc ? base64_encode($guardianCpfEnc['blob']) : null,
            'guardian_relation' => $validated['guardian_relation'] ?? null,
            'legal_basis' => $validated['legal_basis'] ?? 'tutela',
            'key_version' => $this->encryption->getKeyVersion(),
        ]);

        return response()->json([
            'success' => true,
            'patient' => [
                'id' => $patient->id,
                'display_code' => $patient->display_code,
                'name' => $validated['name'],
                'birth_year' => $patient->birth_year,
            ],
        ]);
    }
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_year' => ['required', 'integer', 'min:1920', 'max:' . (int) date('Y')],
            'cpf' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_minor' => ['nullable', 'boolean'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_cpf' => ['nullable', 'string', 'max:20'],
            'guardian_relation' => ['nullable', 'string', 'max:50'],
            'legal_basis' => ['nullable', 'in:tutela,consentimento'],
        ]);

        $tenantId = (string) $patient->tenant_id;
        $id = (string) $patient->id;

        $nameEnc = $this->encryption->encryptField($validated['name'], $tenantId, 'patients', $id);
        $cpf = trim((string) ($validated['cpf'] ?? ''));
        $cpfEnc = $this->encryption->encryptField($cpf, $tenantId, 'patients', $id);
        $cpfBidx = $cpf !== '' ? $this->encryption->generateBlindIndex($cpf, $tenantId) : '';

        $email = trim((string) ($validated['email'] ?? ''));
        $emailEnc = $this->encryption->encryptField($email, $tenantId, 'patients', $id);
        $phone = trim((string) ($validated['phone'] ?? ''));
        $phoneEnc = $this->encryption->encryptField($phone, $tenantId, 'patients', $id);
        $address = trim((string) ($validated['address'] ?? ''));
        $addressEnc = $this->encryption->encryptField($address, $tenantId, 'patients', $id);

        $guardianEnc = null;
        if (! empty($validated['is_minor']) && ! empty($validated['guardian_name'])) {
            $guardianEnc = $this->encryption->encryptField($validated['guardian_name'], $tenantId, 'patients', $id);
        }
        $guardianCpf = trim((string) ($validated['guardian_cpf'] ?? ''));
        $guardianCpfEnc = $guardianCpf !== '' ? $this->encryption->encryptField($guardianCpf, $tenantId, 'patients', $id) : null;

        $patient->update([
            'name_enc' => base64_encode($nameEnc['blob']),
            'cpf_enc' => base64_encode($cpfEnc['blob']),
            'cpf_bidx' => $cpfBidx,
            'email_enc' => base64_encode($emailEnc['blob']),
            'phone_enc' => base64_encode($phoneEnc['blob']),
            'address_enc' => base64_encode($addressEnc['blob']),
            'birth_year' => (int) $validated['birth_year'],
            'is_minor' => (bool) ($validated['is_minor'] ?? $patient->is_minor),
            'guardian_name_enc' => $guardianEnc ? base64_encode($guardianEnc['blob']) : $patient->guardian_name_enc,
            'guardian_cpf_enc' => $guardianCpfEnc ? base64_encode($guardianCpfEnc['blob']) : $patient->guardian_cpf_enc,
            'guardian_relation' => $validated['guardian_relation'] ?? $patient->guardian_relation,
            'legal_basis' => $validated['legal_basis'] ?? $patient->legal_basis,
            'key_version' => $this->encryption->getKeyVersion(),
        ]);

        return response()->json(['success' => true]);
    }
}
