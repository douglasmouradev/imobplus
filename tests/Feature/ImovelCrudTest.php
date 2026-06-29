<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Plano;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImovelCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        Storage::fake('local');
    }

    public function test_dono_can_create_imovel_with_corretor_and_valor(): void
    {
        [$imobiliaria, $dono, $corretor] = $this->tenantComEquipe();

        TenantContext::set($imobiliaria);

        $response = $this->actingAs($dono)->post(route('painel.imoveis.store'), [
            'titulo' => 'Apartamento de luxo em Pinheiros',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'descricao' => 'Amplo apartamento com vista livre.',
            'valor' => '2.450.000,00',
            'valor_condominio' => '3.200,00',
            'valor_iptu' => '18.500,00',
            'area_m2' => 210,
            'quartos' => 4,
            'banheiros' => 4,
            'vagas' => 3,
            'corretor_id' => $corretor->id,
            'cep' => '05422-000',
            'logradouro' => 'Rua dos Pinheiros',
            'numero' => '500',
            'bairro' => 'Pinheiros',
            'cidade' => 'São Paulo',
            'uf' => 'SP',
            'caracteristicas' => ['piscina', 'varanda'],
            'publicado' => '1',
            'fotos' => [
                UploadedFile::fake()->image('sala.jpg'),
            ],
        ]);

        $imovel = Imovel::query()->first();

        $response->assertRedirect(route('painel.imoveis.show', $imovel));

        $this->assertDatabaseHas('imoveis', [
            'titulo' => 'Apartamento de luxo em Pinheiros',
            'corretor_id' => $corretor->id,
            'imobiliaria_id' => $imobiliaria->id,
        ]);

        $this->assertEquals(2450000.0, (float) $imovel->valor);
        $this->assertEquals($corretor->id, $imovel->corretor_id);
        $this->assertCount(1, $imovel->fotos);
    }

    public function test_corretor_cannot_create_imovel(): void
    {
        [$imobiliaria, , $corretor] = $this->tenantComEquipe();

        TenantContext::set($imobiliaria);

        $this->actingAs($corretor)
            ->get(route('painel.imoveis.create'))
            ->assertForbidden();
    }

    public function test_dono_can_open_imoveis_index_and_show(): void
    {
        [$imobiliaria, $dono] = $this->tenantComEquipe();

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $dono->id,
            'titulo' => 'Cobertura nos Jardins',
            'slug' => 'cobertura-jardins',
            'tipo' => 'cobertura',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 4850000,
            'endereco' => ['cidade' => 'SP'],
            'publicado_em' => now(),
        ]);

        $this->actingAs($dono)
            ->get(route('painel.imoveis.index'))
            ->assertOk()
            ->assertSee('Cobertura nos Jardins');

        $this->actingAs($dono)
            ->get(route('painel.imoveis.show', $imovel))
            ->assertOk()
            ->assertSee('Cobertura nos Jardins');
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

        $dono = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'is_super_admin' => false, 'email_verified_at' => now()]);
        $dono->assignRole('dono');

        $corretor = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'is_super_admin' => false, 'email_verified_at' => now()]);
        $corretor->assignRole('corretor');

        return [$imobiliaria, $dono, $corretor];
    }
}
