<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Fortify\Features;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('painel.profile.show', [
            'user' => $request->user(),
            'twoFactorEnabled' => Features::enabled(Features::twoFactorAuthentication())
                && ! is_null($request->user()->two_factor_secret),
            'hasOtherUsers' => $request->user()->imobiliaria_id
                ? \App\Models\User::query()
                    ->where('imobiliaria_id', $request->user()->imobiliaria_id)
                    ->where('id', '!=', $request->user()->id)
                    ->exists()
                : false,
            'notificationLabels' => \App\Support\NotificationPreferences::labels(),
            'notificationPrefs' => $request->user()->preferencias_notificacao ?? [],
        ]);
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $user = $request->user();
        $keys = array_keys(\App\Support\NotificationPreferences::labels());

        $input = [];
        foreach ($keys as $key) {
            $input[$key] = $request->boolean($key);
        }

        $user->update([
            'preferencias_notificacao' => \App\Support\NotificationPreferences::merge($user, $input),
        ]);

        return back()->with('status', 'Preferências de notificação salvas.');
    }

    public function twoFactor(Request $request): View|RedirectResponse
    {
        if (! Features::enabled(Features::twoFactorAuthentication())) {
            abort(404);
        }

        if ($request->user()->two_factor_secret && $request->user()->two_factor_confirmed_at) {
            return redirect()->route('painel.perfil');
        }

        $user = $request->user();

        return view('painel.profile.two-factor', [
            'user' => $user,
            'qrSvg' => $user->two_factor_secret && ! $user->two_factor_confirmed_at
                ? $user->twoFactorQrCodeSvg()
                : null,
        ]);
    }
}
