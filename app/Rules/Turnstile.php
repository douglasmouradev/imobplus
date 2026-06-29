<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Turnstile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! config('imobplus.turnstile.enabled')) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail('Complete a verificação de segurança.');

            return;
        }

        $response = Http::asForm()
            ->timeout(5)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => config('imobplus.turnstile.secret_key'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

        if (! $response->ok() || ! $response->json('success')) {
            $fail('Verificação de segurança inválida. Tente novamente.');
        }
    }
}
