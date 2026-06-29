<?php

namespace App\Actions\Fortify;

use App\Models\Imobiliaria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\SendsPasswordResetLinks;

class SendPasswordResetLink implements SendsPasswordResetLinks
{
    public function sendResetLink(Request $request): string
    {
        $request->validate([
            'email' => ['required', 'email'],
            'subdominio' => ['required', 'string', 'alpha_dash'],
        ]);

        $imobiliaria = Imobiliaria::query()
            ->where('subdominio', Str::lower($request->string('subdominio')->toString()))
            ->where('ativo', true)
            ->first();

        if (! $imobiliaria) {
            return Password::INVALID_USER;
        }

        $user = User::query()
            ->where('email', Str::lower($request->string('email')->toString()))
            ->where('imobiliaria_id', $imobiliaria->id)
            ->first();

        if (! $user) {
            return Password::INVALID_USER;
        }

        return Password::broker()->sendResetLink([
            'email' => $user->email,
            'imobiliaria_id' => $imobiliaria->id,
        ]);
    }
}
