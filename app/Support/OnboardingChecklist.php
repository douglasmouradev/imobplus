<?php

namespace App\Support;

use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\User;

class OnboardingChecklist
{
    /**
     * @return list<array{key: string, label: string, done: bool, url: string|null}>
     */
    public static function items(User $user, ?Imobiliaria $imobiliaria): array
    {
        if (! $imobiliaria) {
            return [];
        }

        $imoveisPublicados = Imovel::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereNotNull('publicado_em')
            ->exists();

        $temImovel = Imovel::query()->where('imobiliaria_id', $imobiliaria->id)->exists();
        $temEquipe = User::query()->where('imobiliaria_id', $imobiliaria->id)->count() > 1;
        $whatsappConfig = filled($imobiliaria->config('whatsapp') ?? $imobiliaria->telefone);

        return [
            [
                'key' => 'email',
                'label' => 'Verificar e-mail',
                'done' => $user->hasVerifiedEmail(),
                'url' => null,
            ],
            [
                'key' => 'imovel',
                'label' => 'Cadastrar primeiro imóvel',
                'done' => $temImovel,
                'url' => route('painel.imoveis.create'),
            ],
            [
                'key' => 'publicar',
                'label' => 'Publicar imóvel no site',
                'done' => $imoveisPublicados,
                'url' => route('painel.imoveis.index'),
            ],
            [
                'key' => 'equipe',
                'label' => 'Convidar um corretor',
                'done' => $temEquipe,
                'url' => route('painel.equipe.create'),
            ],
            [
                'key' => 'site',
                'label' => 'Configurar WhatsApp do site',
                'done' => $whatsappConfig,
                'url' => route('painel.configuracoes.edit'),
            ],
        ];
    }

    /**
     * @param  list<array{done: bool}>  $items
     */
    public static function progress(array $items): int
    {
        if ($items === []) {
            return 100;
        }

        $done = collect($items)->where('done', true)->count();

        return (int) round(($done / count($items)) * 100);
    }
}
