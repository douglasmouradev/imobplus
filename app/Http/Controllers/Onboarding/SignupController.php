<?php

namespace App\Http\Controllers\Onboarding;

use App\Actions\Onboarding\RegisterImobiliaria;
use App\Models\Plano;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class SignupController extends Controller
{
    public function create(Request $request): View
    {
        $planoPreferido = null;

        if ($request->filled('plano')) {
            $planoPreferido = Plano::query()
                ->where('ativo', true)
                ->where('slug', $request->string('plano'))
                ->first();
        }

        return view('onboarding.signup', compact('planoPreferido'));
    }

    public function store(Request $request, RegisterImobiliaria $action): RedirectResponse
    {
        $result = $action->execute($request->all());

        auth()->login($result['user']);

        if (! $result['user']->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('status', 'Conta criada. Confirme seu e-mail para continuar.');
        }

        $planoSlug = $result['imobiliaria']->config('plano_preferido');

        return redirect()->route('billing.index', array_filter(['plano' => $planoSlug]))
            ->with('status', 'Conta criada. Escolha seu plano para começar.');
    }
}
