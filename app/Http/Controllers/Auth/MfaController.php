<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\MfaVerifyRequest;
use App\Services\MfaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MfaController extends Controller
{
    public function __construct(protected MfaService $mfa)
    {
    }

    public function setup(Request $request)
    {
        $user = $request->user();

        if (! $user->mfa_secret) {
            $secret = $this->mfa->generateSecret();
            $user->mfa_secret = $secret;
            $user->save();
        } else {
            $secret = $user->mfa_secret;
        }

        $qr = $this->mfa->getQrCodeUrl(config('app.name', 'PsiFlow'), $user->email, $secret);

        return view('auth.mfa-setup', compact('secret', 'qr'));
    }

    public function confirm(MfaVerifyRequest $request)
    {
        $user = $request->user();
        $secret = $user->mfa_secret;

        if (! $this->mfa->verify($secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        $user->mfa_enabled = true;
        $user->mfa_confirmed_at = now();
        $user->save();

        session(['mfa_verified' => true]);

        return redirect('/dashboard');
    }

    public function verifyForm()
    {
        return view('auth.mfa-verify');
    }

    public function verify(MfaVerifyRequest $request)
    {
        $user = $request->user();

        if (! $this->mfa->verify($user->mfa_secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        session(['mfa_verified' => true]);

        return redirect()->intended('/dashboard');
    }
}
