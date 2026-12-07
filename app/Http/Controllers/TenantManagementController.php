<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantManagementController extends Controller
{
    public function dashboard()
    {
        $metrics = [
            'tenants_total' => \App\Models\Tenant::count(),
            'tenants_psicologa' => \App\Models\Tenant::where('profile_type', 'psicologa')->count(),
            'tenants_psicanalista' => \App\Models\Tenant::where('profile_type', 'psicanalista')->count(),
            'users_total' => \App\Models\User::count(),
            'users_clinical' => \App\Models\User::whereIn('role', ['clinico', 'admin', 'owner'])->count(),
            'payments_total' => \App\Models\Payment::count(),
        ];

        $tenants = \App\Models\Tenant::withCount('users')->orderBy('name')->get();
        $plans = \App\Models\Plan::orderBy('price')->get()->map(function ($plan) {
            $plan->tenants_count = \App\Models\Tenant::where('plan', $plan->slug)->count();
            return $plan;
        });

        return view('superadmin.dashboard', compact('metrics', 'tenants', 'plans'));
    }

    public function index()
    {
        $tenants = Tenant::with('users')->withCount('users')->orderBy('name')->get();

        return view('superadmin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $plans = \App\Models\Plan::where('is_active', true)->orderBy('price')->get();
        return view('superadmin.tenants.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_type' => ['required', 'in:psicologa,psicanalista'],
            'plan' => ['required', 'string', 'max:50'],
            'admin_name' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'admin_password' => ['nullable', 'string', 'min:8'],
            'crp_number' => ['nullable', 'string', 'max:50'],
        ]);

        $tenant = Tenant::create([
            'name' => $validated['name'],
            'profile_type' => $validated['profile_type'],
            'plan' => $validated['plan'],
        ]);

        $access = null;

        if (! empty($validated['admin_email'])) {
            $password = $validated['admin_password'] ?? 'password';

            User::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['admin_name'] ?? $validated['name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($password),
                'role' => 'admin',
                'crp_number' => $validated['crp_number'] ?? null,
            ]);

            $access = [
                'email' => $validated['admin_email'],
                'password' => $password,
            ];
        }

        return redirect()->route('superadmin.tenants.index')
            ->with('status', 'Tenant criado com sucesso.')
            ->with('tenant_access', $access);
    }

    public function edit(Tenant $tenant)
    {
        $admin = $tenant->users()->where('role', 'admin')->first() ?? $tenant->users()->first();
        $plans = \App\Models\Plan::where('is_active', true)->orderBy('price')->get();

        return view('superadmin.tenants.edit', compact('tenant', 'admin', 'plans'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_type' => ['required', 'in:psicologa,psicanalista'],
            'plan' => ['required', 'string', 'max:50'],
            'admin_name' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'admin_password' => ['nullable', 'string', 'min:8'],
            'crp_number' => ['nullable', 'string', 'max:50'],
        ]);

        $tenant->update([
            'name' => $validated['name'],
            'profile_type' => $validated['profile_type'],
            'plan' => $validated['plan'],
        ]);

        $admin = $tenant->users()->where('role', 'admin')->first() ?? $tenant->users()->first();

        if (! empty($validated['admin_email'])) {
            $data = [
                'name' => $validated['admin_name'] ?? ($admin->name ?? $validated['name']),
                'email' => $validated['admin_email'],
                'crp_number' => $validated['crp_number'] ?? ($admin->crp_number ?? null),
            ];

            if (! empty($validated['admin_password'])) {
                $data['password'] = Hash::make($validated['admin_password']);
            }

            if ($admin) {
                $admin->update($data);
            } else {
                User::create(array_merge($data, [
                    'tenant_id' => $tenant->id,
                    'password' => Hash::make($validated['admin_password'] ?? 'password'),
                    'role' => 'admin',
                ]));
            }
        }

        return redirect()->route('superadmin.tenants.index')->with('status', 'Tenant atualizado.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();

        return redirect()->route('superadmin.tenants.index')->with('status', 'Tenant removido.');
    }
}
