<?php

namespace Tests\Feature;

use App\Enums\ContratoStatus;
use App\Enums\ContratoTipo;
use App\Enums\PropostaStatus;
use App\Models\Comissao;
use App\Models\Contrato;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\Proposta;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class FinanceModulesTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_enterprise_plan_can_create_proposta_and_generate_pdf(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'agenda', 'propostas', 'financeiro'],
        ]);

        TenantContext::set($imobiliaria);

        [$imovel, $lead] = $this->seedLeadComImovel($imobiliaria, $dono);

        $this->actingAs($dono)
            ->post(route('painel.propostas.store'), [
                'imovel_id' => $imovel->id,
                'lead_id' => $lead->id,
                'valor_proposto' => 480000,
                'observacao' => 'Primeira oferta',
            ])
            ->assertRedirect();

        $proposta = Proposta::query()->first();
        $this->assertNotNull($proposta);
        $this->assertSame('proposta', $lead->fresh()->estagio->value);

        $this->actingAs($dono)
            ->get(route('painel.propostas.pdf', $proposta))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_professional_plan_cannot_access_propostas(): void
    {
        $plano = Plano::factory()->create([
            'recursos' => ['site_publico', 'crm_completo', 'agenda'],
        ]);
        [$imobiliaria, $dono] = $this->createTenantWithDono([], ['plano_id' => $plano->id]);

        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.propostas.index'))
            ->assertRedirect(route('billing.index'));
    }

    public function test_dono_can_create_contrato_from_aceita_proposta(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'agenda', 'propostas', 'financeiro'],
        ]);

        TenantContext::set($imobiliaria);

        [$imovel, $lead] = $this->seedLeadComImovel($imobiliaria, $dono);

        $proposta = Proposta::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'imovel_id' => $imovel->id,
            'lead_id' => $lead->id,
            'valor_proposto' => 500000,
            'status' => PropostaStatus::Aceita,
        ]);

        $this->actingAs($dono)
            ->post(route('painel.contratos.store'), [
                'proposta_id' => $proposta->id,
                'tipo' => 'locacao',
                'locador_nome' => 'Proprietário Teste',
                'locatario_nome' => $lead->nome,
                'valor' => 500000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('contratos', [
            'imobiliaria_id' => $imobiliaria->id,
            'proposta_id' => $proposta->id,
        ]);
    }

    public function test_dono_can_register_and_pay_comissao(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'agenda', 'propostas', 'financeiro'],
        ]);

        TenantContext::set($imobiliaria);

        $corretor = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $corretor->assignRole('corretor');

        $contrato = Contrato::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'tipo' => ContratoTipo::CompraVenda,
            'status' => ContratoStatus::Ativo,
            'campos_dinamicos' => ['valor' => 1000000],
        ]);

        $this->actingAs($dono)
            ->post(route('painel.comissoes.store'), [
                'corretor_id' => $corretor->id,
                'contrato_id' => $contrato->id,
                'valor' => 30000,
                'percentual' => 3,
            ])
            ->assertRedirect(route('painel.comissoes.index'));

        $comissao = Comissao::query()->first();
        $this->assertNotNull($comissao);

        $this->actingAs($dono)
            ->patch(route('painel.comissoes.pagar', $comissao))
            ->assertRedirect();

        $this->assertSame('pago', $comissao->fresh()->status_pagamento->value);
    }

    public function test_kanban_drag_updates_lead_estagio_via_json(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();

        TenantContext::set($imobiliaria);

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $dono->id,
            'nome' => 'Lead Kanban Drag',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->patchJson(route('painel.leads.estagio', $lead), ['estagio' => 'contato'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertSame('contato', $lead->fresh()->estagio->value);
    }

    /**
     * @return array{0: Imovel, 1: Lead}
     */
    private function seedLeadComImovel($imobiliaria, User $dono): array
    {
        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Casa Teste',
            'slug' => 'casa-teste',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'São Paulo', 'uf' => 'SP'],
        ]);

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'imovel_id' => $imovel->id,
            'corretor_id' => $dono->id,
            'nome' => 'Lead Proposta',
            'origem' => 'site',
            'estagio' => 'contato',
        ]);

        return [$imovel, $lead];
    }
}
