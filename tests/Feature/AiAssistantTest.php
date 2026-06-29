<?php

namespace Tests\Feature;

use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class AiAssistantTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        config([
            'imobplus.ai.enabled' => true,
            'imobplus.ai.openai_api_key' => 'sk-test-key',
            'imobplus.ai.model' => 'gpt-4o-mini',
        ]);
    }

    public function test_chat_returns_ai_reply(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'agenda', 'ia_assistente'],
        ]);
        TenantContext::set($imobiliaria);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Olá! Posso ajudar com leads.']]],
            ]),
        ]);

        $this->actingAs($dono)
            ->postJson(route('assistente.chat'), ['message' => 'Como converter leads?'])
            ->assertOk()
            ->assertJsonPath('reply', 'Olá! Posso ajudar com leads.');

        $this->assertDatabaseHas('ai_assistant_messages', [
            'user_id' => $dono->id,
            'role' => 'assistant',
        ]);
    }

    public function test_imovel_description_generation(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'ia_assistente'],
        ]);
        TenantContext::set($imobiliaria);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Apartamento luminoso no centro da cidade.']]],
            ]),
        ]);

        $this->actingAs($dono)
            ->postJson(route('assistente.descricao-imovel'), [
                'titulo' => 'Apto Centro',
                'tipo' => 'apartamento',
                'finalidade' => 'venda',
                'cidade' => 'São Paulo',
                'bairro' => 'Centro',
            ])
            ->assertOk()
            ->assertJsonPath('descricao', 'Apartamento luminoso no centro da cidade.');
    }

    public function test_lead_suggestion_returns_score_and_message(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'ia_assistente'],
        ]);
        TenantContext::set($imobiliaria);

        $lead = Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Carlos',
            'email' => 'carlos@test.local',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [[
                    'message' => ['content' => '{"score":75,"mensagem":"Olá Carlos, vi seu interesse.","proximos_passos":["Ligar hoje","Enviar fotos"]}'],
                ]],
            ]),
        ]);

        $this->actingAs($dono)
            ->postJson(route('assistente.leads.sugestao', $lead))
            ->assertOk()
            ->assertJsonPath('score', 75)
            ->assertJsonPath('mensagem', 'Olá Carlos, vi seu interesse.');
    }

    public function test_starter_plan_can_access_ai(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_basico'],
        ]);
        TenantContext::set($imobiliaria);

        config([
            'imobplus.ai.enabled' => true,
            'imobplus.ai.openai_api_key' => null,
            'imobplus.ai.mock_in_local' => true,
        ]);

        $this->actingAs($dono)
            ->postJson(route('assistente.chat'), ['message' => 'Como publicar imóvel?'])
            ->assertOk();
    }

    public function test_ai_disabled_when_turned_off(): void
    {
        config([
            'imobplus.ai.enabled' => false,
            'imobplus.ai.openai_api_key' => null,
            'imobplus.ai.mock_in_local' => false,
        ]);

        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'ia_assistente'],
        ]);
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->postJson(route('assistente.chat'), ['message' => 'teste'])
            ->assertStatus(422)
            ->assertJsonPath('message', fn ($m) => str_contains($m, 'indisponível'));
    }

    public function test_local_mock_works_without_openai_key(): void
    {
        config([
            'imobplus.ai.enabled' => true,
            'imobplus.ai.openai_api_key' => null,
            'imobplus.ai.mock_in_local' => true,
        ]);

        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'ia_assistente'],
        ]);
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->postJson(route('assistente.chat'), ['message' => 'Como publicar imóvel?'])
            ->assertOk()
            ->assertJsonPath('reply', fn ($r) => str_contains($r, 'Imóveis'));
    }

    public function test_guest_can_chat_without_auth(): void
    {
        config([
            'imobplus.ai.enabled' => true,
            'imobplus.ai.openai_api_key' => null,
            'imobplus.ai.mock_in_local' => true,
        ]);

        $this->postJson(route('assistente.chat'), ['message' => 'O que é o Imob+?'])
            ->assertOk()
            ->assertJsonPath('reply', fn ($r) => is_string($r) && $r !== '');
    }

    public function test_marketing_home_includes_ai_widget(): void
    {
        config(['imobplus.ai.enabled' => true, 'imobplus.ai.mock_in_local' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="ai-assistant-root"', false);
    }
}
