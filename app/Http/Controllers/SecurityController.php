<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogService;

class SecurityController extends Controller
{
    public function index()
    {
        $chainValid = app(AuditLogService::class)->verifyChain();
        $users = User::orderBy('name')->get();
        $metrics = [
            'users_total' => $users->count(),
            'mfa_enabled' => $users->where('mfa_enabled', true)->count(),
            'superadmins' => $users->where('role', 'superadmin')->count(),
            'without_mfa' => $users->where('mfa_enabled', false)->count(),
        ];

        return view('superadmin.security.index', compact('chainValid', 'users', 'metrics'));
    }
}
