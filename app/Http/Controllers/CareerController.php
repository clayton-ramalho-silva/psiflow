<?php

namespace App\Http\Controllers;

use App\Models\ProfessionalProfile;
use App\Services\ProfessionalProfileService;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function __construct(protected ProfessionalProfileService $service)
    {
    }

    public function show(Request $request)
    {
        $tenantId = session('tenant_id') ?? $request->user()?->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);
        if (! $tenant) {
            abort(403);
        }
        $profile = $this->service->getOrCreate($tenant, $request->user());

        return response()->json([
            'approach' => $profile->approach,
            'crp_number' => $profile->crp_number,
            'bio' => $profile->bio,
            'whatsapp' => $profile->whatsapp,
            'instagram' => $profile->instagram,
            'calculated_session_price' => $profile->calculated_session_price,
        ]);
    }

    public function publicShow(string $slug)
    {
        $profile = ProfessionalProfile::where('slug', $slug)->firstOrFail();
        $tenant = $profile->tenant;
        $user = $profile->user;

        return view('career.public', compact('profile', 'tenant', 'user'));
    }

    public function update(Request $request)
    {
        $tenantId = session('tenant_id') ?? $request->user()?->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);
        if (! $tenant) {
            abort(403);
        }

        $validated = $request->validate([
            'approach' => ['nullable', 'string', 'max:255'],
            'crp_number' => ['nullable', 'string', 'max:50'],
            'bio' => ['nullable', 'string'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'calculated_session_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $profile = $this->service->update($tenant, $validated, $request->user());

        return response()->json(['success' => true, 'profile' => [
            'approach' => $profile->approach,
            'crp_number' => $profile->crp_number,
            'bio' => $profile->bio,
            'whatsapp' => $profile->whatsapp,
            'instagram' => $profile->instagram,
            'calculated_session_price' => $profile->calculated_session_price,
        ]]);
    }
}
