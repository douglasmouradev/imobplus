<?php

namespace Database\Seeders;

use App\Models\Plano;
use Illuminate\Database\Seeder;

class PlanoSeeder extends Seeder
{
    public function run(): void
    {
        $planos = [
            [
                'nome' => 'Starter',
                'slug' => 'starter',
                'descricao' => 'Para imobiliárias iniciando a digitalização.',
                'preco_mensal' => 149.00,
                'stripe_price_id' => env('STRIPE_PRICE_STARTER'),
                'limite_imoveis' => 30,
                'limite_usuarios' => 3,
                'dias_trial' => 14,
                'recursos' => ['site_publico', 'crm_basico', 'ia_assistente'],
                'ordem' => 1,
            ],
            [
                'nome' => 'Profissional',
                'slug' => 'profissional',
                'descricao' => 'Para equipes em crescimento com CRM completo e agenda de visitas.',
                'preco_mensal' => 349.00,
                'stripe_price_id' => env('STRIPE_PRICE_PROFISSIONAL'),
                'limite_imoveis' => 150,
                'limite_usuarios' => 10,
                'dias_trial' => 14,
                'recursos' => ['site_publico', 'crm_completo', 'agenda', 'ia_assistente'],
                'ordem' => 2,
            ],
            [
                'nome' => 'Enterprise',
                'slug' => 'enterprise',
                'descricao' => 'Para operações de alto volume com propostas, contratos, comissões e API.',
                'preco_mensal' => 799.00,
                'stripe_price_id' => env('STRIPE_PRICE_ENTERPRISE'),
                'limite_imoveis' => 9999,
                'limite_usuarios' => 50,
                'dias_trial' => 14,
                'recursos' => ['site_publico', 'crm_completo', 'agenda', 'propostas', 'financeiro', 'api', 'ia_assistente'],
                'ordem' => 3,
            ],
        ];

        foreach ($planos as $plano) {
            Plano::query()->updateOrCreate(
                ['slug' => $plano['slug']],
                $plano,
            );
        }
    }
}
