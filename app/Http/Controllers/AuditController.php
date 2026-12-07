<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Services\AuditLogService;

class AuditController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('tenant')->orderByDesc('at')->paginate(25);
        $chainValid = app(AuditLogService::class)->verifyChain();

        return view('superadmin.audit.index', compact('logs', 'chainValid'));
    }
}
