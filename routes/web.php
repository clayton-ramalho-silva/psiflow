<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Ajax\PatientAjaxController;
use App\Http\Controllers\Ajax\ClinicalRecordAjaxController;
use App\Http\Controllers\ReceitaSaudeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\TenantManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

use App\Http\Controllers\PrivateNoteController;

Route::middleware(['auth', 'tenant', 'inactivity'])->prefix('ajax')->group(function () {
    Route::get('patients/search', [PatientAjaxController::class, 'search'])->name('ajax.patients.search');
    Route::post('patients', [PatientAjaxController::class, 'store'])->name('ajax.patients.store');
    Route::put('patients/{patient}', [PatientAjaxController::class, 'update'])->name('ajax.patients.update');
    Route::post('clinical-records/autosave-draft', [ClinicalRecordAjaxController::class, 'autosaveDraft'])->name('ajax.clinical-records.autosave');
    Route::post('clinical-records/store', [ClinicalRecordAjaxController::class, 'store'])->name('ajax.clinical-records.store');
    Route::post('clinical-records/{record}/correction', [ClinicalRecordAjaxController::class, 'correct'])->name('ajax.clinical-records.correction');
});

Route::middleware(['auth', 'tenant', 'inactivity'])->group(function () {
    Route::get('/tenants/{tenant}/receita-saude/batch', [ReceitaSaudeController::class, 'batch'])->name('receita-saude.batch');
    Route::get('/tenants/{tenant}/receita-saude/unissued', [ReceitaSaudeController::class, 'unissued'])->name('receita-saude.unissued');
});

Route::middleware(['auth', 'tenant', 'inactivity'])->group(function () {
    Route::post('/patients/{patient}/documents/contract', [DocumentController::class, 'storeContract'])->name('documents.contract');
    Route::post('/patients/{patient}/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/patients/{patient}/documents', [DocumentController::class, 'index'])->name('patients.documents.index');
    Route::get('/patients/{patient}/export', function (\App\Models\Patient $patient) {
        $service = app(\App\Services\ClinicalRecordService::class);
        $path = $service->exportPatientRecord($patient);
        return response()->download($path);
    })->name('patients.export');
    Route::post('/patients/{patient}/archive', function (\App\Models\Patient $patient) {
        $patient->archived_at = now();
        $patient->save();
        return response()->json(['success' => true]);
    })->name('patients.archive');
    Route::post('/documents/{document}/accept', [DocumentController::class, 'accept'])->name('documents.accept');
});

Route::middleware(['auth', 'superadmin', 'inactivity'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('dashboard', [TenantManagementController::class, 'dashboard'])->name('dashboard');
    Route::resource('tenants', TenantManagementController::class);
});

Route::middleware(['auth', 'inactivity'])->group(function () {
    Route::get('/patients', function () {
        $encryption = app(\App\Services\Security\EnvelopeEncryptionService::class);
        $tenantId = session('tenant_id') ?? (auth()->user()->tenant_id ?? null);

        $patients = \App\Models\Patient::orderBy('created_at', 'desc')->get()->map(function ($patient) use ($encryption) {
            $name = $patient->display_code;
            try {
                $name = $encryption->decryptField(
                    base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
            } catch (\Throwable $e) {
                // keep display code as fallback
            }

            return (object) [
                'id' => $patient->id,
                'display_code' => $patient->display_code,
                'name' => $name,
                'birth_year' => $patient->birth_year,
                'status' => $patient->archived_at ? 'Arquivado' : 'Ativo',
                'created_at' => $patient->created_at,
            ];
        });

        return view('patients.index', compact('patients'));
    })->name('patients.index');
    Route::get('/agenda', fn () => view('agenda.index'))->name('agenda.index');
    Route::get('/prontuario/{patient?}', function ($patientId = null) {
        $patient = null;
                        $records = collect();
        $privateNotes = collect();
        $documents = collect();
        $firstSessionDate = null;
        $sessionCount = 0;
        if ($patientId) {
            $model = \App\Models\Patient::find($patientId);
            if ($model) {
                $encryption = app(\App\Services\Security\EnvelopeEncryptionService::class);
                $name = $model->display_code;
                try {
                    $name = $encryption->decryptField(
                        base64_decode($model->name_enc, true) ?: $model->name_enc,
                        (string) $model->tenant_id,
                        'patients',
                        (string) $model->id
                    );
                } catch (\Throwable $e) {
                }
                $patient = (object) [
                    'id' => $model->id,
                    'display_code' => $model->display_code,
                    'name' => $name,
                    'birth_year' => $model->birth_year,
                    'age' => now()->year - (int) $model->birth_year,
                    'is_minor' => (bool) $model->is_minor,
                    'cpf' => '',
                    'email' => '',
                    'phone' => '',
                    'address' => '',
                    'guardian_name' => '',
                    'guardian_cpf' => '',
                    'guardian_relation' => $model->guardian_relation,
                    'legal_basis' => $model->legal_basis,
                    'status' => $model->archived_at ? 'Arquivado' : 'Ativo',
                ];
                // try decrypt cpf for form
                try {
                    $patient->cpf = $encryption->decryptField(
                        base64_decode($model->cpf_enc, true) ?: $model->cpf_enc,
                        (string) $model->tenant_id,
                        'patients',
                        (string) $model->id
                    );
                } catch (\Throwable $e) {
                    $patient->cpf = '';
                }
                // decrypt new pii fields
                foreach (['email' => 'email_enc', 'phone' => 'phone_enc', 'address' => 'address_enc'] as $prop => $col) {
                    try {
                        $patient->{$prop} = $encryption->decryptField(
                            base64_decode($model->{$col}, true) ?: $model->{$col},
                            (string) $model->tenant_id,
                            'patients',
                            (string) $model->id
                        );
                    } catch (\Throwable $e) {
                        $patient->{$prop} = '';
                    }
                }
                try {
                    $patient->guardian_name = $model->guardian_name_enc ? $encryption->decryptField(
                        base64_decode($model->guardian_name_enc, true) ?: $model->guardian_name_enc,
                        (string) $model->tenant_id,
                        'patients',
                        (string) $model->id
                    ) : '';
                } catch (\Throwable $e) {
                    $patient->guardian_name = '';
                }
                try {
                    $patient->guardian_cpf = $model->guardian_cpf_enc ? $encryption->decryptField(
                        base64_decode($model->guardian_cpf_enc, true) ?: $model->guardian_cpf_enc,
                        (string) $model->tenant_id,
                        'patients',
                        (string) $model->id
                    ) : '';
                } catch (\Throwable $e) {
                    $patient->guardian_cpf = '';
                }

                // documents
                $docs = \App\Models\Document::where('patient_id', $model->id)->orderBy('created_at', 'desc')->get();
                foreach ($docs as $dc) {
                    $documents->push((object) [
                        'id' => $dc->id,
                        'type' => $dc->type,
                        'title' => $dc->title,
                        'created_at' => $dc->created_at,
                        'accepted_at' => $dc->accepted_at,
                    ]);
                }

                // private notes
                $pnotes = \App\Models\PrivateNote::where('patient_id', $model->id)
                    ->where('author_id', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->get();
                foreach ($pnotes as $pn) {
                    $pc = '';
                    try {
                        $pc = $encryption->decryptField(
                            base64_decode($pn->content_enc, true) ?: $pn->content_enc,
                            (string) $pn->tenant_id,
                            'private_notes',
                            (string) $pn->patient_id
                        );
                    } catch (\Throwable $e) {
                        $pc = '[erro ao descriptografar]';
                    }
                    $privateNotes->push((object) [
                        'id' => $pn->id,
                        'content' => $pc,
                        'created_at' => $pn->created_at,
                    ]);
                }

                // clinical records
                $crs = \App\Models\ClinicalRecord::where('patient_id', $model->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
                $sessionCount = $crs->count();
                $firstSessionDate = $crs->min('session_date');
                $total = $crs->count();
                $i = 0;
                foreach ($crs as $cr) {
                    $content = '';
                    try {
                        $content = $encryption->decryptField(
                            base64_decode($cr->content_enc, true) ?: $cr->content_enc,
                            (string) $cr->tenant_id,
                            'clinical_records',
                            (string) $cr->id
                        );
                    } catch (\Throwable $e) {
                        $content = '[erro ao descriptografar]';
                    }
                    $authorName = '';
                    if ($cr->author_id) {
                        $u = \App\Models\User::find($cr->author_id);
                        $authorName = $u ? $u->name : '';
                    }
                    $records->push((object) [
                        'id' => $cr->id,
                        'session_number' => $total - $i,
                        'session_date' => $cr->session_date,
                        'created_at' => $cr->created_at,
                        'kind' => $cr->kind,
                        'content' => $content,
                        'content_hash' => $cr->content_hash,
                        'author_name' => $authorName,
                    ]);
                    $i++;
                }
            }
        }
        return view('clinical-records.index', compact('patient', 'records', 'privateNotes', 'documents', 'firstSessionDate', 'sessionCount'));
    })->name('clinical-records.index');
    Route::get('/financeiro', fn () => view('finance.index'))->name('finance.index');
    Route::get('/documentos', fn () => view('documents.index'))->name('documents.index');
    Route::get('/carreira', fn () => view('career.index'))->name('career.index');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/patients/{patient}/private-notes', [PrivateNoteController::class, 'index'])->name('private-notes.index');
    Route::post('/patients/{patient}/private-notes', [PrivateNoteController::class, 'store'])->name('private-notes.store');
    Route::get('/private-notes/{note}', [PrivateNoteController::class, 'show'])->name('private-notes.show');
    Route::delete('/private-notes/{note}', [PrivateNoteController::class, 'destroy'])->name('private-notes.destroy');
});
