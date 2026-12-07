<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'session.inactivity_timeout' => Setting::get('session.inactivity_timeout', 15),
            'app.name' => Setting::get('app.name', 'PsiFlow'),
        ];

        return view('superadmin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'inactivity_timeout' => ['required', 'integer', 'min:1', 'max:1440'],
            'app_name' => ['required', 'string', 'max:255'],
        ]);

        Setting::set('session.inactivity_timeout', $validated['inactivity_timeout']);
        Setting::set('app.name', $validated['app_name']);

        return redirect()->route('superadmin.settings')->with('status', 'Configurações atualizadas.');
    }
}
