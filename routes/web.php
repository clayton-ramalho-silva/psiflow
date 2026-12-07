<?php

use App\Http\Controllers\Ajax\AppointmentAjaxController;
use App\Http\Controllers\Ajax\ClinicalRecordAjaxController;
use App\Http\Controllers\Ajax\PatientAjaxController;
use App\Http\Controllers\Ajax\PaymentAjaxController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceitaSaudeController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TenantManagementController;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/profissional/{slug}', [CareerController::class, 'publicShow'])->name('career.public');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

use App\Http\Controllers\PrivateNoteController;
use App\Models\Appointment;
use App\Models\ClinicalRecord;
use App\Models\Document;
use App\Models\Patient;
use App\Models\PrivateNote;
use App\Models\User;
use App\Services\AppointmentService;
use App\Services\ClinicalRecordService;
use App\Services\Security\EnvelopeEncryptionService;
use Carbon\Carbon;
use Illuminate\Http\Request;

Route::middleware(['auth', 'tenant', 'inactivity'])->prefix('ajax')->group(function () {
    Route::get('patients/search', [PatientAjaxController::class, 'search'])->name('ajax.patients.search');
    Route::post('patients', [PatientAjaxController::class, 'store'])->name('ajax.patients.store');
    Route::put('patients/{patient}', [PatientAjaxController::class, 'update'])->name('ajax.patients.update');
    Route::post('clinical-records/autosave-draft', [ClinicalRecordAjaxController::class, 'autosaveDraft'])->name('ajax.clinical-records.autosave');
    Route::post('clinical-records/store', [ClinicalRecordAjaxController::class, 'store'])->name('ajax.clinical-records.store');
    Route::post('clinical-records/{record}/correction', [ClinicalRecordAjaxController::class, 'correct'])->name('ajax.clinical-records.correction');

    Route::get('appointments', [AppointmentAjaxController::class, 'index'])->name('ajax.appointments.index');
    Route::post('appointments', [AppointmentAjaxController::class, 'store'])->name('ajax.appointments.store');
    Route::get('appointments/{appointment}', [AppointmentAjaxController::class, 'show'])->name('ajax.appointments.show');
    Route::put('appointments/{appointment}', [AppointmentAjaxController::class, 'update'])->name('ajax.appointments.update');
    Route::post('appointments/{appointment}/cancel', [AppointmentAjaxController::class, 'cancel'])->name('ajax.appointments.cancel');
    Route::post('appointments/{appointment}/start', [AppointmentAjaxController::class, 'start'])->name('ajax.appointments.start');
    Route::post('appointments/{appointment}/no-show', [AppointmentAjaxController::class, 'noShow'])->name('ajax.appointments.no-show');
    Route::post('appointments/{appointment}/reminder', [AppointmentAjaxController::class, 'reminder'])->name('ajax.appointments.reminder');

    Route::get('payments', [PaymentAjaxController::class, 'index'])->name('ajax.payments.index');
    Route::post('payments', [PaymentAjaxController::class, 'store'])->name('ajax.payments.store');
    Route::get('payments/{payment}', [PaymentAjaxController::class, 'show'])->name('ajax.payments.show');
    Route::put('payments/{payment}', [PaymentAjaxController::class, 'update'])->name('ajax.payments.update');
    Route::post('payments/{payment}/mark-paid', [PaymentAjaxController::class, 'markPaid'])->name('ajax.payments.mark-paid');
    Route::post('payments/{payment}/issue-receipt', [PaymentAjaxController::class, 'issueReceipt'])->name('ajax.payments.issue-receipt');
    Route::post('payments/{payment}/send-receipt', [PaymentAjaxController::class, 'sendReceipt'])->name('ajax.payments.send-receipt');
    Route::delete('payments/{payment}', [PaymentAjaxController::class, 'destroy'])->name('ajax.payments.destroy');
});

Route::middleware(['auth', 'tenant', 'inactivity'])->group(function () {
    Route::get('/tenants/{tenant}/receita-saude/batch', [ReceitaSaudeController::class, 'batch'])->name('receita-saude.batch');
    Route::get('/tenants/{tenant}/receita-saude/unissued', [ReceitaSaudeController::class, 'unissued'])->name('receita-saude.unissued');
});

Route::middleware(['auth', 'tenant', 'inactivity'])->group(function () {
    Route::post('/patients/{patient}/documents/contract', [DocumentController::class, 'storeContract'])->name('documents.contract');
    Route::post('/patients/{patient}/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/patients/{patient}/documents', [DocumentController::class, 'index'])->name('patients.documents.index');
    Route::get('/patients/{patient}/export', function (Patient $patient) {
        $service = app(ClinicalRecordService::class);
        $path = $service->exportPatientRecord($patient);

        return response()->download($path);
    })->name('patients.export');
    Route::post('/patients/{patient}/archive', function (Patient $patient) {
        $patient->archived_at = now();
        $patient->save();

        return response()->json(['success' => true]);
    })->name('patients.archive');
    Route::post('/documents/{document}/accept', [DocumentController::class, 'accept'])->name('documents.accept');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
});

Route::middleware(['auth', 'superadmin', 'inactivity'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('dashboard', [TenantManagementController::class, 'dashboard'])->name('dashboard');
    Route::resource('tenants', TenantManagementController::class)->except(['show']);
    Route::get('audit', [AuditController::class, 'index'])->name('audit');
    Route::get('security', [SecurityController::class, 'index'])->name('security');
    Route::get('settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::resource('plans', PlanController::class)->except(['show']);
});

Route::middleware(['auth', 'inactivity'])->group(function () {
    Route::get('/patients', function () {
        $encryption = app(EnvelopeEncryptionService::class);
        $tenantId = session('tenant_id') ?? (auth()->user()->tenant_id ?? null);

        $patients = Patient::orderBy('created_at', 'desc')->get()->map(function ($patient) use ($encryption) {
            $name = $patient->display_code;
            try {
                $name = $encryption->decryptField(
                    base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
            } catch (Throwable $e) {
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
    Route::get('/agenda', function (Request $request) {
        $encryption = app(EnvelopeEncryptionService::class);

        $patients = Patient::orderBy('created_at', 'desc')->get()->map(function ($patient) use ($encryption) {
            $name = $patient->display_code;
            try {
                $name = $encryption->decryptField(
                    base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
            } catch (Throwable $e) {
                // keep display code as fallback
            }

            return (object) [
                'id' => $patient->id,
                'display_code' => $patient->display_code,
                'name' => $name,
            ];
        });

        $weekStart = $request->query('week');
        $from = $weekStart ? Carbon::parse($weekStart)->startOfWeek() : now()->startOfWeek();
        $to = $from->copy()->endOfWeek();
        $appointments = app(AppointmentService::class)->listForPeriod($from, $to);

        $appointmentData = $appointments->map(fn ($a) => [
            'id' => (string) $a->id,
            'patient_id' => (string) $a->patient_id,
            'patient_label' => $a->patient_label,
            'professional_id' => (string) $a->professional_id,
            'starts_at' => $a->starts_at?->toIso8601String(),
            'ends_at' => $a->ends_at?->toIso8601String(),
            'modality' => $a->modality,
            'status' => $a->status,
            'reminder_channel' => $a->reminder_channel,
        ])->values()->all();

        $patientData = $patients->map(fn ($p) => [
            'id' => (string) $p->id,
            'display_code' => $p->display_code,
            'name' => $p->name,
        ])->values()->all();

        return view('agenda.index', compact('patients', 'appointments', 'from', 'to', 'appointmentData', 'patientData'));
    })->name('agenda.index');
    Route::get('/prontuario/{patient?}', function ($patientId = null) {
        $patient = null;
        $records = collect();
        $appointments = collect();
        $privateNotes = collect();
        $documents = collect();
        $firstSessionDate = null;
        $sessionCount = 0;
        if ($patientId) {
            $model = Patient::find($patientId);
            if ($model) {
                $encryption = app(EnvelopeEncryptionService::class);
                $name = $model->display_code;
                try {
                    $name = $encryption->decryptField(
                        base64_decode($model->name_enc, true) ?: $model->name_enc,
                        (string) $model->tenant_id,
                        'patients',
                        (string) $model->id
                    );
                } catch (Throwable $e) {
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
                } catch (Throwable $e) {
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
                    } catch (Throwable $e) {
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
                } catch (Throwable $e) {
                    $patient->guardian_name = '';
                }
                try {
                    $patient->guardian_cpf = $model->guardian_cpf_enc ? $encryption->decryptField(
                        base64_decode($model->guardian_cpf_enc, true) ?: $model->guardian_cpf_enc,
                        (string) $model->tenant_id,
                        'patients',
                        (string) $model->id
                    ) : '';
                } catch (Throwable $e) {
                    $patient->guardian_cpf = '';
                }

                // documents
                $docs = Document::where('patient_id', $model->id)->orderBy('created_at', 'desc')->get();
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
                $pnotes = PrivateNote::where('patient_id', $model->id)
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
                    } catch (Throwable $e) {
                        $pc = '[erro ao descriptografar]';
                    }
                    $privateNotes->push((object) [
                        'id' => $pn->id,
                        'content' => $pc,
                        'created_at' => $pn->created_at,
                    ]);
                }

                // appointments for this patient
                $appts = Appointment::where('patient_id', $model->id)->orderBy('starts_at')->get();
                foreach ($appts as $ap) {
                    $appointments->push((object) [
                        'id' => $ap->id,
                        'starts_at' => $ap->starts_at,
                        'ends_at' => $ap->ends_at,
                        'status' => $ap->status,
                        'modality' => $ap->modality,
                    ]);
                }

                // clinical records
                $crs = ClinicalRecord::where('patient_id', $model->id)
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
                    } catch (Throwable $e) {
                        $content = '[erro ao descriptografar]';
                    }
                    $authorName = '';
                    if ($cr->author_id) {
                        $u = User::find($cr->author_id);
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
        $appointment = null;
        if (request('appointment')) {
            $appointment = Appointment::find(request('appointment'));
        }

        $sessionDate = request('date');
        if (! $sessionDate && $appointment && $appointment->starts_at) {
            $sessionDate = $appointment->starts_at->toDateString();
        }

        return view('clinical-records.index', compact('patient', 'records', 'appointments', 'privateNotes', 'documents', 'firstSessionDate', 'sessionCount', 'appointment', 'sessionDate'));
    })->name('clinical-records.index');
    Route::get('/financeiro', function () {
        $tenantId = session('tenant_id') ?? (auth()->user()->tenant_id ?? null);
        $service = app(PaymentService::class);
        $now = now();
        $from = $now->copy()->startOfMonth();
        $to = $now->copy()->endOfMonth();
        $payments = $service->listForPeriod($from, $to, ['tenant_id' => $tenantId]);
        $summary = $service->summaryForMonth($now->year, $now->month, $tenantId);
        $unissued = $service->unissued($tenantId);

        return view('finance.index', compact('payments', 'summary', 'unissued'));
    })->name('finance.index');
    Route::get('/documentos', function () {
        $encryption = app(EnvelopeEncryptionService::class);
        $tenantId = session('tenant_id') ?? (auth()->user()->tenant_id ?? null);
        $patients = Patient::where('tenant_id', $tenantId)->orderBy('created_at', 'desc')->get()->map(function ($patient) use ($encryption) {
            $name = $patient->display_code;
            try {
                $name = $encryption->decryptField(
                    base64_decode($patient->name_enc, true) ?: $patient->name_enc,
                    (string) $patient->tenant_id,
                    'patients',
                    (string) $patient->id
                );
            } catch (Throwable $e) {
            }

            return (object) [
                'id' => $patient->id,
                'display_code' => $patient->display_code,
                'name' => $name,
            ];
        });

        return view('documents.index', compact('patients'));
    })->name('documents.index');
    Route::get('/carreira', fn () => view('career.index'))->name('career.index');
    Route::get('/perfil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/perfil/info', [ProfileController::class, 'updateInfo'])->name('profile.info');
    Route::put('/perfil/senha', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/perfil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/perfil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::get('/carreira/profile', [CareerController::class, 'show'])->name('career.profile.show');
    Route::put('/carreira/profile', [CareerController::class, 'update'])->name('career.profile.update');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/patients/{patient}/private-notes', [PrivateNoteController::class, 'index'])->name('private-notes.index');
    Route::post('/patients/{patient}/private-notes', [PrivateNoteController::class, 'store'])->name('private-notes.store');
    Route::get('/private-notes/{note}', [PrivateNoteController::class, 'show'])->name('private-notes.show');
    Route::delete('/private-notes/{note}', [PrivateNoteController::class, 'destroy'])->name('private-notes.destroy');
});
