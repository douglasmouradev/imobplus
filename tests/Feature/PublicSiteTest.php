<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Plano;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_site_lists_published_imoveis(): void
    {
        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha Imóveis',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'a@a.local',
            'ativo' => true,
        ]);

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Apartamento Publicado',
            'slug' => 'ap-publicado',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'SP'],
            'publicado_em' => now(),
        ]);

        $this->get(route('site.imoveis', 'alpha-imoveis'))
            ->assertOk()
            ->assertSee('Apartamento Publicado');
    }

    public function test_public_site_filters_by_finalidade(): void
    {
        [$imobiliaria] = $this->seedTenant();

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Para Venda',
            'slug' => 'para-venda',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'SP'],
            'publicado_em' => now(),
        ]);

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Para Aluguel',
            'slug' => 'para-aluguel',
            'tipo' => 'apartamento',
            'finalidade' => 'aluguel',
            'status' => 'disponivel',
            'valor' => 5000,
            'endereco' => ['cidade' => 'SP'],
            'publicado_em' => now(),
        ]);

        $this->get(route('site.imoveis', ['subdominio' => 'alpha-imoveis', 'finalidade' => 'venda']))
            ->assertOk()
            ->assertSee('Para Venda')
            ->assertDontSee('Para Aluguel');
    }

    public function test_public_site_has_seo_meta_on_home(): void
    {
        [$imobiliaria] = $this->seedTenant();

        $this->get(route('site.home', 'alpha-imoveis'))
            ->assertOk()
            ->assertSee('Imóveis premium', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false);
    }

    public function test_public_site_imovel_has_json_ld(): void
    {
        [$imobiliaria] = $this->seedTenant();

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Apartamento Publicado',
            'slug' => 'ap-publicado',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'São Paulo', 'bairro' => 'Jardins'],
            'publicado_em' => now(),
        ]);

        $this->get(route('site.imovel', ['subdominio' => 'alpha-imoveis', 'imovel' => $imovel]))
            ->assertOk()
            ->assertSee('RealEstateListing', false)
            ->assertSee('Apartamento Publicado —', false);
    }

    public function test_public_site_sitemap_lists_published_imoveis(): void
    {
        [$imobiliaria] = $this->seedTenant();

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Apartamento Publicado',
            'slug' => 'ap-publicado',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'SP'],
            'publicado_em' => now(),
        ]);

        $response = $this->get(route('site.sitemap', $imobiliaria->subdominio));

        $response->assertOk()
            ->assertSee(route('site.imovel', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel]), false);

        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
    }

    /**
     * @return array{0: Imobiliaria}
     */
    private function seedTenant(): array
    {
        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha Imóveis',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'a@a.local',
            'ativo' => true,
        ]);

        return [$imobiliaria];
    }

    public function test_public_site_shows_published_imovel_detail(): void
    {
        [$imobiliaria] = $this->seedTenant();

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Apartamento Publicado',
            'slug' => 'ap-publicado',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'endereco' => ['cidade' => 'SP'],
            'publicado_em' => now(),
        ]);

        $this->get(route('site.imovel', ['subdominio' => 'alpha-imoveis', 'imovel' => $imovel]))
            ->assertOk()
            ->assertSee('Apartamento Publicado');
    }
}
