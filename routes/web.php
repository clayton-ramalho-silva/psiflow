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
    Route::post('clinical-records/autosave-draft', [ClinicalRecordAjaxController::class, 'autosaveDraft'])->name('ajax.clinical-records.autosave');
    Route::post('clinical-records/store', [ClinicalRecordAjaxController::class, 'store'])->name('ajax.clinical-records.store');
});

Route::middleware(['auth', 'tenant', 'inactivity'])->group(function () {
    Route::get('/tenants/{tenant}/receita-saude/batch', [ReceitaSaudeController::class, 'batch'])->name('receita-saude.batch');
    Route::get('/tenants/{tenant}/receita-saude/unissued', [ReceitaSaudeController::class, 'unissued'])->name('receita-saude.unissued');
});

Route::middleware(['auth', 'tenant', 'inactivity'])->group(function () {
    Route::post('/patients/{patient}/documents/contract', [DocumentController::class, 'storeContract'])->name('documents.contract');
    Route::post('/patients/{patient}/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::post('/documents/{document}/accept', [DocumentController::class, 'accept'])->name('documents.accept');
});

Route::middleware(['auth', 'superadmin', 'inactivity'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('dashboard', [TenantManagementController::class, 'dashboard'])->name('dashboard');
    Route::resource('tenants', TenantManagementController::class);
});

Route::middleware(['auth', 'inactivity'])->group(function () {
    Route::get('/patients', fn () => view('patients.index'))->name('patients.index');
    Route::get('/agenda', fn () => view('agenda.index'))->name('agenda.index');
    Route::get('/prontuario', fn () => view('clinical-records.index'))->name('clinical-records.index');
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
