<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\ClinicalRecord;
use App\Models\Patient;
use App\Services\ClinicalRecordService;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ClinicalRecordAjaxController extends Controller
{
    public function __construct(
        protected ClinicalRecordService $records,
        protected EnvelopeEncryptionService $encryption,
    ) {
    }

    public function autosaveDraft(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'uuid'],
            'content' => ['nullable', 'string'],
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);

        $encrypted = $this->encryption->encryptField(
            (string) ($validated['content'] ?? ''),
            (string) $patient->tenant_id,
            'clinical_records_draft',
            (string) $patient->id
        );

        $key = 'draft:' . auth()->id() . ':' . $patient->id;
        Cache::put($key, base64_encode($encrypted['blob']), now()->addMinutes(30));

        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'uuid'],
            'content' => ['required', 'string'],
            'session_date' => ['nullable', 'date'],
            'kind' => ['nullable', 'in:evolucao,anamnese,encaminhamento,encerramento'],
            'appointment_id' => ['nullable', 'uuid'],
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);

        $record = $this->records->addEvolution($patient, [
            'content' => $validated['content'],
            'session_date' => $validated['session_date'] ?? null,
            'kind' => $validated['kind'] ?? 'evolucao',
            'appointment_id' => $validated['appointment_id'] ?? null,
        ], $request->user());

        $content = $validated['content'];
        $card = view('partials.clinical-record-card', compact('record', 'content'))->render();

        return response()->json([
            'success' => true,
            'record' => $record,
            'card' => $card,
        ]);
    }

    public function correct(Request $request, ClinicalRecord $record)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $correction = $this->records->addCorrection($record, $validated['content'], $request->user());

        $content = $validated['content'];
        $card = view('partials.clinical-record-card', ['record' => $correction, 'content' => $content])->render();

        return response()->json([
            'success' => true,
            'record' => $correction,
            'card' => $card,
        ]);
    }
}
