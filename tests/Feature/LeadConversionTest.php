<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadConversionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dono_can_convert_lead_to_cliente(): void
    {
        [$imobiliaria, $dono] = $this->tenant();

        TenantContext::set($imobiliaria);

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'João Lead',
            'email' => 'joao@lead.com',
            'telefone' => '11988887777',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->post(route('painel.leads.convert', $lead))
            ->assertRedirect();

        $lead->refresh();
        $this->assertNotNull($lead->cliente_id);
        $this->assertDatabaseHas('clientes', [
            'id' => $lead->cliente_id,
            'nome' => 'João Lead',
            'email' => 'joao@lead.com',
        ]);
        $this->assertDatabaseHas('lead_interacoes', [
            'lead_id' => $lead->id,
            'conteudo' => 'Lead convertido em cliente.',
        ]);
    }

    public function test_dono_can_add_interacao(): void
    {
        [$imobiliaria, $dono] = $this->tenant();

        TenantContext::set($imobiliaria);

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Lead Interação',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->post(route('painel.leads.interacoes.store', $lead), [
                'tipo' => 'ligacao',
                'conteudo' => 'Cliente retornou a ligação.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('lead_interacoes', [
            'lead_id' => $lead->id,
            'tipo' => 'ligacao',
            'conteudo' => 'Cliente retornou a ligação.',
        ]);
    }

    /**
     * @return array{0: Imobiliaria, 1: User}
     */
    private function tenant(): array
    {
        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 10, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id, 'nome' => 'Test', 'slug' => 'test', 'subdominio' => 'test',
            'email' => 't@t.local', 'ativo' => true, 'trial_ends_at' => now()->addDays(14),
        ]);

        $dono = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $dono->assignRole('dono');

        return [$imobiliaria, $dono];
    }
}
