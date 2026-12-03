<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Patient;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CfpDocumentService
{
    public function generateOnlineTherapyContract(Patient $patient, User $author, array $data = []): Document
    {
        $html = view('documents.online-therapy-contract', [
            'patient' => $patient,
            'author' => $author,
            'data' => $data,
        ])->render();

        $pdf = Pdf::loadHTML($html);
        $output = $pdf->output();

        $document = Document::create([
            'tenant_id' => $patient->tenant_id,
            'patient_id' => $patient->id,
            'author_id' => $author->id,
            'type' => 'contrato_online',
            'title' => 'Contrato Terapêutico de Atendimento Online',
            'content_enc' => base64_encode($output),
            'devolutiva_realizada' => false,
            'key_version' => 1,
        ]);

        $path = 'documents/' . $document->id . '.pdf';
        Storage::disk('local')->put($path, $output);

        return $document;
    }

    public function generateCfpDocument(Patient $patient, User $author, string $type, array $data = []): Document
    {
        $allowed = ['atestado', 'declaracao', 'relatorio', 'laudo'];
        if (! in_array($type, $allowed, true)) {
            throw new \InvalidArgumentException('Tipo de documento inválido.');
        }

        if (empty($data['devolutiva_realizada']) || $data['devolutiva_realizada'] !== true) {
            throw new \RuntimeException('Confirmação de devolutiva realizada é obrigatória.');
        }

        $required = ['content'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \RuntimeException("Campo obrigatório ausente: {$field}.");
            }
        }

        $title = match ($type) {
            'atestado' => 'Atestado Psicológico',
            'declaracao' => 'Declaração',
            'relatorio' => 'Relatório Psicológico',
            'laudo' => 'Laudo Psicológico',
        };

        $html = view('documents.cfp-document', [
            'patient' => $patient,
            'author' => $author,
            'type' => $type,
            'title' => $title,
            'data' => $data,
        ])->render();

        $pdf = Pdf::loadHTML($html);
        $output = $pdf->output();

        $document = Document::create([
            'tenant_id' => $patient->tenant_id,
            'patient_id' => $patient->id,
            'author_id' => $author->id,
            'type' => $type,
            'title' => $title,
            'content_enc' => base64_encode($output),
            'devolutiva_realizada' => true,
            'key_version' => 1,
        ]);

        $path = 'documents/' . $document->id . '.pdf';
        Storage::disk('local')->put($path, $output);

        return $document;
    }

    public function accept(Document $document, string $ip, string $userAgent): void
    {
        $document->accepted_at = now();
        $document->accepted_ip_hash = hash('sha256', $ip);
        $document->accepted_user_agent = $userAgent;
        $document->save();
    }
}
