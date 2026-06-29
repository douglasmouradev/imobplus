<?php

namespace Database\Factories;

use App\Models\Imobiliaria;
use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Imobiliaria>
 */
class ImobiliariaFactory extends Factory
{
    protected $model = Imobiliaria::class;

    public function definition(): array
    {
        $nome = fake()->company().' Imóveis';
        $slug = Str::slug($nome);

        return [
            'plano_id' => Plano::factory(),
            'nome' => $nome,
            'slug' => $slug,
            'subdominio' => $slug,
            'email' => fake()->unique()->companyEmail(),
            'telefone' => fake()->phoneNumber(),
            'ativo' => true,
            'trial_ends_at' => now()->addDays(14),
        ];
    }
}
