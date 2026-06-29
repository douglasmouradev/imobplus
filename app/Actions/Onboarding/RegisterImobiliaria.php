<?php

namespace App\Actions\Onboarding;

use App\Models\Imobiliaria;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Notifications\WelcomeNotification;
use App\Rules\Turnstile;
use App\Services\Automation\LeadAutomationEngine;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterImobiliaria
{
    /**
     * @param  array<string, mixed>  $input
     * @return array{imobiliaria: Imobiliaria, user: User}
     */
    public function execute(array $input): array
    {
        $validator = Validator::make($input, [
            'nome_imobiliaria' => ['required', 'string', 'max:120'],
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'subdominio' => [
                'required',
                'string',
                'alpha_dash',
                'min:3',
                'max:40',
                Rule::unique('imobiliarias', 'subdominio'),
                Rule::notIn(['app', 'www', 'admin', 'api', 'mail']),
            ],
            'accept_terms' => ['accepted'],
            'cf-turnstile-response' => [new Turnstile],
            'plano' => ['nullable', 'string', 'exists:planos,slug'],
        ]);

        $validator->validate();

        $data = $validator->validated();
        $slug = Str::slug($data['nome_imobiliaria']);
        $privacyVersion = config('imobplus.legal_version');
        $acceptedIp = request()->ip();

        return DB::transaction(function () use ($data, $slug, $privacyVersion, $acceptedIp) {
            $configuracoes = [];

            if (! empty($data['plano'])) {
                $configuracoes['plano_preferido'] = $data['plano'];
            }

            $imobiliaria = Imobiliaria::query()->create([
                'nome' => $data['nome_imobiliaria'],
                'slug' => $this->uniqueSlug($slug),
                'subdominio' => Str::lower($data['subdominio']),
                'email' => $data['email'],
                'telefone' => $data['telefone'] ?? null,
                'ativo' => true,
                'trial_ends_at' => now()->addDays(config('imobplus.trial_days', 14)),
                'terms_accepted_at' => now(),
                'privacy_version' => $privacyVersion,
                'terms_accepted_ip' => $acceptedIp,
                'configuracoes' => $configuracoes,
            ]);

            $user = User::query()->create([
                'imobiliaria_id' => $imobiliaria->id,
                'name' => $data['nome'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'terms_accepted_at' => now(),
                'privacy_version' => $privacyVersion,
                'terms_accepted_ip' => $acceptedIp,
            ]);

            $user->sendEmailVerificationNotification();

            $user->assignRole('dono');

            LeadAutomationEngine::seedDefaults($imobiliaria->id);

            Notification::send($user, new WelcomeNotification($imobiliaria));

            Log::info('onboarding.signup', [
                'imobiliaria_id' => $imobiliaria->id,
                'subdominio' => $imobiliaria->subdominio,
            ]);

            return [
                'imobiliaria' => $imobiliaria,
                'user' => $user,
            ];
        });
    }

    private function uniqueSlug(string $slug): string
    {
        $base = $slug;
        $counter = 1;

        while (Imobiliaria::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
