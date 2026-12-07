<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $tenant = Tenant::create([
            'name' => $request->input('tenant_name'),
            'profile_type' => $request->input('profile_type'),
            'plan' => $request->input('plan', 'semente'),
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'crp_number' => $request->input('crp_number'),
            'role' => 'clinico',
        ]);

        Auth::login($user);
        session(['tenant_id' => $tenant->id]);

        return redirect()->intended('/dashboard');
    }
}
