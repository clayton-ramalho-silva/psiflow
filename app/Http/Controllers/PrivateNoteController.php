<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\Patient;
use App\Models\PrivateNote;
use App\Services\Security\EnvelopeEncryptionService;
use Illuminate\Http\Request;

class PrivateNoteController extends Controller
{
    public function __construct(protected EnvelopeEncryptionService $encryption)
    {
    }

    public function index(Patient $patient)
    {
        $this->authorize('viewAny', PrivateNote::class);

        $notes = PrivateNote::where('patient_id', $patient->id)
            ->where('author_id', auth()->id())
            ->get();

        return response()->json($notes);
    }

    public function store(Request $request, Patient $patient)
    {
        $this->authorize('create', PrivateNote::class);

        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $encrypted = $this->encryption->encryptField(
            $validated['content'],
            (string) $patient->tenant_id,
            'private_notes',
            (string) $patient->id
        );

        $note = PrivateNote::create([
            'tenant_id' => $patient->tenant_id,
            'patient_id' => $patient->id,
            'author_id' => auth()->id(),
            'content_enc' => base64_encode($encrypted['blob']),
            'key_version' => $this->encryption->getKeyVersion(),
        ]);

        return response()->json($note, 201);
    }

    public function show(PrivateNote $note)
    {
        $this->authorize('view', $note);

        $content = $this->encryption->decryptField(
            base64_decode($note->content_enc, true),
            (string) $note->tenant_id,
            'private_notes',
            (string) $note->id
        );

        return response()->json(['content' => $content]);
    }

    public function destroy(PrivateNote $note)
    {
        $this->authorize('delete', $note);
        $note->delete();

        return response()->noContent();
    }
}
