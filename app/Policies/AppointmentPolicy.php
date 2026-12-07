<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $this->sameTenant($user, $appointment)
            && ($appointment->professional_id === $user->id || in_array($user->role, ['admin', 'owner'], true));
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $this->sameTenant($user, $appointment)
            && ($appointment->professional_id === $user->id || in_array($user->role, ['admin', 'owner'], true));
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $this->sameTenant($user, $appointment)
            && ($appointment->professional_id === $user->id || in_array($user->role, ['admin', 'owner'], true));
    }

    protected function sameTenant(User $user, Appointment $appointment): bool
    {
        $tenantId = session('tenant_id') ?? $user->tenant_id;

        return $tenantId !== null && (string) $appointment->tenant_id === (string) $tenantId;
    }
}
