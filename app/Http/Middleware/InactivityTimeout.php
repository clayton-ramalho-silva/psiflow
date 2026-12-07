<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\Response;

class InactivityTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        $timeoutMinutes = (int) (Setting::get('session.inactivity_timeout') ?? config('session.inactivity_timeout', env('SESSION_INACTIVITY_TIMEOUT', 15)));

        if (Auth::check()) {
            $lastActivity = session('last_activity');

            if ($lastActivity && (time() - $lastActivity) > ($timeoutMinutes * 60)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Session expired due to inactivity.'], 419);
                }

                return redirect()->route('login')->withErrors(['email' => 'Sessão expirada por inatividade.']);
            }

            session(['last_activity' => time()]);
        }

        return $next($request);
    }
}
