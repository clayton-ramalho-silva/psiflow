<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $profile = $this->input('profile_type', 'psicologa');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'profile_type' => ['required', 'in:psicologa,psicanalista'],
            'tenant_name' => ['required', 'string', 'max:255'],
            'plan' => ['nullable', 'in:semente,inicio,consultorio,arquivo,profissional,clinica'],
        ];

        if ($profile === 'psicologa') {
            $rules['crp_number'] = ['required', 'string', 'max:50'];
        } else {
            $rules['crp_number'] = ['nullable', 'string', 'max:50'];
        }

        return $rules;
    }
}
