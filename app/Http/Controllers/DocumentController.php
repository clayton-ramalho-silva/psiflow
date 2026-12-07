<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Patient;
use App\Services\CfpDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct(protected CfpDocumentService $service)
    {
    }

    public function index(Patient $patient)
    {
        $docs = Document::where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($docs->map(function ($d) {
            return [
                'id' => $d->id,
                'type' => $d->type,
                'title' => $d->title,
                'created_at' => optional($d->created_at)->format('d/m/Y H:i'),
                'accepted_at' => optional($d->accepted_at)->format('d/m/Y H:i'),
            ];
        }));
    }

    public function storeContract(Request $request, Patient $patient)
    {
        $document = $this->service->generateOnlineTherapyContract($patient, $request->user(), $request->all());

        return response()->json(['success' => true, 'document_id' => $document->id]);
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:atestado,declaracao,relatorio,laudo'],
            'content' => ['required', 'string'],
            'devolutiva_realizada' => ['required', 'boolean'],
        ]);

        $document = $this->service->generateCfpDocument($patient, $request->user(), $validated['type'], $validated);

        return response()->json(['success' => true, 'document_id' => $document->id]);
    }

    public function download(Request $request, Document $document)
    {
        $tenantId = (string) (session('tenant_id') ?? $request->user()?->tenant_id);
        if ($tenantId && (string) $document->tenant_id !== $tenantId) {
            abort(403);
        }

        $path = 'documents/' . $document->id . '.pdf';
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->download($path, ($document->title ?: 'documento') . '.pdf');
        }

        if ($document->content_enc) {
            $content = base64_decode($document->content_enc, true);
            if ($content !== false) {
                return response($content, 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . ($document->title ?: 'documento') . '.pdf"',
                ]);
            }
        }

        abort(404);
    }

    public function accept(Request $request, Document $document)
    {
        $this->service->accept($document, $request->ip(), (string) $request->userAgent());

        return response()->json(['success' => true]);
    }
}
