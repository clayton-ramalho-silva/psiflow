<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $tenant = Tenant::create([
            'name' => fake()->company(),
            'profile_type' => 'psicologa',
            'plan' => 'semente',
        ]);

        $professional = User::create([
            'tenant_id' => $tenant->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => 'clinico',
        ]);

        $patient = Patient::create([
            'tenant_id' => $tenant->id,
            'display_code' => 'P-' . str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'name_enc' => '',
            'cpf_enc' => '',
            'cpf_bidx' => '',
            'birth_year' => fake()->numberBetween(1970, 2005),
            'key_version' => 1,
        ]);

        $start = now()->addDay()->setTime(10, 0);

        return [
            'tenant_id' => $tenant->id,
            'patient_id' => $patient->id,
            'professional_id' => $professional->id,
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHour(),
            'modality' => 'presencial',
            'status' => 'scheduled',
            'reminder_channel' => 'none',
        ];
    }
}