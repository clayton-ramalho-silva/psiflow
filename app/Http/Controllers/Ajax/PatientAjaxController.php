<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Http\Request;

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
}
