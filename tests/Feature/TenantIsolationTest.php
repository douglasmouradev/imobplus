<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Plano;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_tenant_cannot_view_another_tenants_imovel(): void
    {
        [$imobA, $userA] = $this->makeTenant('alpha');
        [$imobB, , $imovelB] = $this->makeTenantWithImovel('beta');

        TenantContext::set($imobA);

        $this->actingAs($userA)
            ->get(route('painel.imoveis.show', $imovelB))
            ->assertNotFound();
    }

    public function test_tenant_cannot_view_another_tenants_cliente(): void
    {
        [$imobA, $userA] = $this->makeTenant('alpha');
        [$imobB] = $this->makeTenant('beta');

        TenantContext::set($imobB);
        $clienteB = Cliente::query()->create([
            'imobiliaria_id' => $imobB->id,
            'nome' => 'Cliente Beta',
            'tipo' => 'comprador',
        ]);

        TenantContext::set($imobA);

        $this->actingAs($userA)
            ->get(route('painel.clientes.show', $clienteB))
            ->assertNotFound();
    }

    public function test_inactive_tenant_is_logged_out(): void
    {
        [$imobiliaria, $user] = $this->makeTenant('gamma');
        $imobiliaria->update(['ativo' => false]);

        $this->actingAs($user)
            ->get(route('painel.dashboard'))
            ->assertRedirect(route('login'));
    }

    /**
     * @return array{0: Imobiliaria, 1: User}
     */
    private function makeTenant(string $subdominio): array
    {
        $plano = Plano::query()->create([
            'nome' => 'Starter',
            'slug' => $subdominio.'-plano',
            'preco_mensal' => 99,
            'limite_imoveis' => 50,
            'limite_usuarios' => 5,
            'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => ucfirst($subdominio),
            'slug' => $subdominio,
            'subdominio' => $subdominio,
            'email' => "contato@{$subdominio}.local",
            'ativo' => true,
            'trial_ends_at' => now()->addDays(14),
        ]);

        $user = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $user->assignRole('dono');

        return [$imobiliaria, $user];
    }

    /**
     * @return array{0: Imobiliaria, 1: User, 2: Imovel}
     */
    private function makeTenantWithImovel(string $subdominio): array
    {
        [$imobiliaria, $user] = $this->makeTenant($subdominio);

        TenantContext::set($imobiliaria);

        $imovel = Imovel::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Imóvel '.$subdominio,
            'slug' => 'imovel-'.$subdominio,
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'SP', 'uf' => 'SP'],
        ]);

        TenantContext::clear();

        return [$imobiliaria, $user, $imovel];
    }
}
