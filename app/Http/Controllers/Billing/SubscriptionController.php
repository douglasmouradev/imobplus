<?php

namespace App\Http\Controllers\Billing;

use App\Models\Plano;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('billing.gerenciar'), 403);

        $imobiliaria = $request->user()->imobiliaria;
        $planos = Plano::query()->where('ativo', true)->orderBy('ordem')->get();
        $planoDestaque = $request->string('plano')->toString()
            ?: ($imobiliaria->config('plano_preferido') ?? '');

        return view('billing.index', [
            'imobiliaria' => $imobiliaria,
            'planos' => $planos,
            'assinatura' => $imobiliaria->subscription('default'),
            'planoDestaque' => $planoDestaque,
        ]);
    }

    public function checkout(Request $request, Plano $plano): RedirectResponse
    {
        abort_unless($request->user()?->can('billing.gerenciar'), 403);

        $imobiliaria = $request->user()->imobiliaria;

        abort_unless($plano->ativo && $plano->stripe_price_id, 404);

        $checkout = $imobiliaria->newSubscription('default', $plano->stripe_price_id)
            ->trialDays($plano->dias_trial)
            ->allowPromotionCodes()
            ->checkout([
                'success_url' => route('billing.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('billing.index'),
                'metadata' => [
                    'plano_id' => $plano->id,
                    'imobiliaria_id' => $imobiliaria->id,
                ],
            ]);

        return redirect($checkout->url);
    }

    public function success(Request $request): RedirectResponse
    {
        // Sincronização de plano/assinatura ocorre exclusivamente via webhook Stripe.
        return redirect()->route('painel.dashboard')
            ->with('status', 'Obrigado! Sua assinatura será confirmada em instantes.');
    }

    public function portal(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->can('billing.gerenciar'), 403);

        return redirect($request->user()->imobiliaria->billingPortalUrl(route('billing.index')));
    }
}
