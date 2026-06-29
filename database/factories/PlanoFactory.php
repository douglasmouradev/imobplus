<?php

namespace Database\Factories;

use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plano>
 */
class PlanoFactory extends Factory
{
    protected $model = Plano::class;

    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'nome' => ucfirst($slug),
            'slug' => $slug,
            'descricao' => fake()->sentence(),
            'preco_mensal' => fake()->randomFloat(2, 99, 799),
            'limite_imoveis' => 50,
            'limite_usuarios' => 5,
            'dias_trial' => 14,
            'recursos' => ['site_publico', 'crm_completo', 'agenda'],
            'ativo' => true,
            'ordem' => 1,
        ];
    }

    public function starter(): static
    {
        return $this->state(fn () => [
            'recursos' => ['site_publico', 'crm_basico'],
            'limite_imoveis' => 30,
            'limite_usuarios' => 3,
        ]);
    }
}
