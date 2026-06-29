<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Imobiliaria;
use App\Models\Plano;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dono_can_create_cliente(): void
    {
        [$imobiliaria, $dono, $corretor] = $this->tenantComEquipe();

        TenantContext::set($imobiliaria);

        $response = $this->actingAs($dono)->post(route('painel.clientes.store'), [
            'nome' => 'Carlos Eduardo Silva',
            'tipo' => 'comprador',
            'email' => 'carlos@email.com',
            'telefone' => '(11) 98888-7777',
            'cpf_cnpj' => '123.456.789-00',
            'corretor_id' => $corretor->id,
            'observacoes' => 'Busca apartamento 3 quartos.',
        ]);

        $cliente = Cliente::query()->first();

        $response->assertRedirect(route('painel.clientes.show', $cliente));

        $this->assertDatabaseHas('clientes', [
            'nome' => 'Carlos Eduardo Silva',
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $corretor->id,
        ]);
    }

    public function test_corretor_can_create_cliente(): void
    {
        [$imobiliaria, , $corretor] = $this->tenantComEquipe();

        TenantContext::set($imobiliaria);

        $this->actingAs($corretor)
            ->post(route('painel.clientes.store'), [
                'nome' => 'Maria Souza',
                'tipo' => 'locatario',
                'telefone' => '(21) 97777-6666',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('clientes', ['nome' => 'Maria Souza']);
    }

    /**
     * @return array{0: Imobiliaria, 1: User, 2: User}
     */
    private function tenantComEquipe(): array
    {
        $plano = Plano::query()->create([
            'nome' => 'Profissional',
            'slug' => 'profissional',
            'preco_mensal' => 349,
            'limite_imoveis' => 150,
            'limite_usuarios' => 10,
            'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha Imóveis',
            'slug' => 'alpha',
            'subdominio' => 'alpha',
            'email' => 'contato@alpha.local',
            'ativo' => true,
            'trial_ends_at' => now()->addDays(14),
        ]);

        $dono = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $dono->assignRole('dono');

        $corretor = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $corretor->assignRole('corretor');

        return [$imobiliaria, $dono, $corretor];
    }
}
