<?php

namespace App\Services;

use App\Models\ProfessionalProfile;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Str;

class ProfessionalProfileService
{
    public function getOrCreate(Tenant $tenant, ?User $user = null): ProfessionalProfile
    {
        $profile = ProfessionalProfile::firstOrNew(['tenant_id' => $tenant->id]);
        if (! $profile->exists) {
            $profile->user_id = $user?->id;
            $profile->crp_number = $user?->crp_number;
            $profile->slug = Str::slug(($tenant->name ?: 'profissional')) . '-' . substr((string) $tenant->id, 0, 8);
            $profile->save();
        }
        return $profile;
    }

    public function update(Tenant $tenant, array $data, ?User $user = null): ProfessionalProfile
    {
        $profile = $this->getOrCreate($tenant, $user);
        $profile->fill([
            'user_id' => $user?->id ?? $profile->user_id,
            'approach' => $data['approach'] ?? $profile->approach,
            'crp_number' => $data['crp_number'] ?? $profile->crp_number,
            'bio' => $data['bio'] ?? $profile->bio,
            'whatsapp' => $data['whatsapp'] ?? $profile->whatsapp,
            'instagram' => $data['instagram'] ?? $profile->instagram,
            'calculated_session_price' => $data['calculated_session_price'] ?? $profile->calculated_session_price,
        ]);
        $profile->save();
        return $profile;
    }
}
