<?php

namespace App\Services\Ai;

use App\Exceptions\AiServiceException;
use App\Models\AiAssistantMessage;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\AiUsageLogger;
use App\Support\Money;
use Illuminate\Support\Facades\Cache;

class AiAssistantService
{
    public function __construct(
        private AiChatClient $client,
    ) {}

    public static function isAvailable(): bool
    {
        return AiChatClient::isAvailable();
    }

    public static function isMockMode(): bool
    {
        return AiChatClient::isMockMode();
    }

    /** @deprecated Use isAvailable() */
    public static function isConfigured(): bool
    {
        return self::isAvailable();
    }

    public function chat(User $user, string $message, ?string $contexto = null): string
    {
        $this->assertEnabled();
        $this->assertWithinDailyLimit(TenantContext::id() ?? $user->imobiliaria_id);

        $history = AiAssistantMessage::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get()
            ->reverse()
            ->map(fn (AiAssistantMessage $m) => [
                'role' => $m->role,
                'content' => $m->content,
            ])
            ->all();

        $messages = [
            ['role' => 'system', 'content' => $this->systemPrompt($user, $contexto)],
            ...$history,
            ['role' => 'user', 'content' => $message],
        ];

        $reply = $this->client->chat($messages);

        $this->storeMessage($user, 'user', $message, $contexto);
        $this->storeMessage($user, 'assistant', $reply, $contexto);

        AiUsageLogger::log('chat', $user, TenantContext::id() ?? $user->imobiliaria_id, (int) (strlen($message) + strlen($reply)) / 4);

        return $reply;
    }

    public function chatFor(?User $user, string $message, ?string $contexto = null): string
    {
        if (! $user) {
            return $this->guestChat($message, $contexto);
        }

        if ($user->isSuperAdmin() && ! $user->imobiliaria_id) {
            return $this->sessionChat(
                $message,
                $contexto,
                $this->adminSystemPrompt($user, $contexto),
                'ai_admin_history',
            );
        }

        return $this->chat($user, $message, $contexto);
    }

    /**
     * @return list<array{id: int|string, role: string, content: string, created_at: string}>
     */
    public function historyFor(?User $user, int $limit = 30): array
    {
        if (! $user) {
            return $this->sessionHistory('ai_guest_history', $limit);
        }

        if ($user->isSuperAdmin() && ! $user->imobiliaria_id) {
            return $this->sessionHistory('ai_admin_history', $limit);
        }

        return $this->history($user, $limit);
    }

    private function guestChat(string $message, ?string $contexto): string
    {
        return $this->sessionChat(
            $message,
            $contexto,
            $this->guestSystemPrompt($contexto),
            'ai_guest_history',
        );
    }

    private function sessionChat(string $message, ?string $contexto, string $systemPrompt, string $sessionKey): string
    {
        $this->assertEnabled();

        $history = collect(session($sessionKey, []))
            ->take(-10)
            ->map(fn (array $m) => ['role' => $m['role'], 'content' => $m['content']])
            ->all();

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ...$history,
            ['role' => 'user', 'content' => $message],
        ];

        $reply = $this->client->chat($messages);

        session([
            $sessionKey => array_slice([
                ...session($sessionKey, []),
                ['role' => 'user', 'content' => $message, 'created_at' => now()->toIso8601String()],
                ['role' => 'assistant', 'content' => $reply, 'created_at' => now()->toIso8601String()],
            ], -30),
        ]);

        AiUsageLogger::log('chat_guest', null, null, (int) (strlen($message) + strlen($reply)) / 4);

        return $reply;
    }

    /**
     * @return list<array{id: int|string, role: string, content: string, created_at: string}>
     */
    private function sessionHistory(string $sessionKey, int $limit): array
    {
        return collect(session($sessionKey, []))
            ->take(-$limit)
            ->values()
            ->map(fn (array $m, int $i) => [
                'id' => $i,
                'role' => $m['role'],
                'content' => $m['content'],
                'created_at' => $m['created_at'] ?? '',
            ])
            ->all();
    }

    private function guestSystemPrompt(?string $contexto): string
    {
        $base = 'Você é o assistente virtual do Imob+, plataforma SaaS para imobiliárias no Brasil. '
            .'Ajude visitantes a entender planos, trial gratuito, CRM, site público, agenda de visitas e cadastro de imóveis. '
            .'Responda em português brasileiro, de forma clara e objetiva. '
            .'Para usar o painel completo, oriente a criar conta em /cadastro ou entrar em /login. '
            .'Não invente preços ou funcionalidades; se não souber, indique a página de planos ou o suporte.';

        if ($contexto) {
            $base .= " Contexto da página: {$contexto}.";
        }

        return $base;
    }

    private function adminSystemPrompt(User $user, ?string $contexto): string
    {
        $base = 'Você é o assistente Imob+ para administradores da plataforma. '
            .'Ajude com gestão de tenants, planos, billing, métricas do admin e boas práticas de suporte. '
            .'Responda em português brasileiro. Usuário: '.$user->name.'.';

        if ($contexto) {
            $base .= " Contexto da página: {$contexto}.";
        }

        return $base;
    }

    /**
     * @param  array<string, mixed>  $dados
     */
    public function generateImovelDescription(array $dados): string
    {
        $this->assertEnabled();
        $this->assertWithinDailyLimit(TenantContext::id());

        $prompt = "Gere uma descrição atrativa em português brasileiro para anúncio imobiliário.\n\n"
            ."Dados:\n".$this->formatImovelData($dados)."\n\n"
            .'Regras: 2 a 4 parágrafos, tom profissional e acolhedor, sem emojis, sem inventar dados não informados, '
            .'destaque localização e diferenciais. Não inclua preço no texto.';

        return $this->client->chat([
            ['role' => 'system', 'content' => 'Você é redator especializado em imóveis no Brasil.'],
            ['role' => 'user', 'content' => $prompt],
        ], 0.8);
    }

    public function generateImovelDescriptionFromModel(Imovel $imovel): string
    {
        return $this->generateImovelDescription($this->imovelToArray($imovel));
    }

    /**
     * @return array{score: int, mensagem: string, proximos_passos: list<string>}
     */
    public function suggestLeadFollowUp(Lead $lead): array
    {
        $this->assertEnabled();
        $this->assertWithinDailyLimit(TenantContext::id());

        $lead->loadMissing(['imovel', 'corretor', 'interacoes']);

        $context = implode("\n", array_filter([
            'Nome: '.$lead->nome,
            'E-mail: '.($lead->email ?? '—'),
            'Telefone: '.($lead->telefone ?? '—'),
            'Estágio: '.$lead->estagio->label(),
            'Origem: '.$lead->origem->label(),
            'Imóvel: '.($lead->imovel?->titulo ?? '—'),
            'Observações: '.($lead->observacoes ?? '—'),
            'Interações recentes: '.$lead->interacoes->take(3)->pluck('conteudo')->implode(' | '),
            'Última atualização: '.$lead->updated_at?->diffForHumans(),
        ]));

        $raw = $this->client->chat([
            ['role' => 'system', 'content' => 'Você é consultor de vendas imobiliárias. Responda APENAS em JSON válido com as chaves: score (0-100 inteiro), mensagem (texto sugerido para WhatsApp ou e-mail, até 500 caracteres), proximos_passos (array de até 3 strings curtas).'],
            ['role' => 'user', 'content' => "Analise este lead e sugira follow-up:\n\n".$context],
        ], 0.5, 800);

        $parsed = json_decode($this->extractJson($raw), true);

        if (! is_array($parsed)) {
            return [
                'score' => 50,
                'mensagem' => $raw,
                'proximos_passos' => ['Revisar manualmente a sugestão da IA'],
            ];
        }

        return [
            'score' => (int) min(100, max(0, $parsed['score'] ?? 50)),
            'mensagem' => (string) ($parsed['mensagem'] ?? $raw),
            'proximos_passos' => array_values(array_slice((array) ($parsed['proximos_passos'] ?? []), 0, 3)),
        ];
    }

    /**
     * @return list<array{id: int, role: string, content: string, created_at: string}>
     */
    public function history(User $user, int $limit = 30): array
    {
        return AiAssistantMessage::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit($limit)
            ->get()
            ->reverse()
            ->map(fn (AiAssistantMessage $m) => [
                'id' => $m->id,
                'role' => $m->role,
                'content' => $m->content,
                'created_at' => $m->created_at?->toIso8601String() ?? '',
            ])
            ->values()
            ->all();
    }

    private function assertEnabled(): void
    {
        if (! AiChatClient::isAvailable()) {
            throw new AiServiceException(
                'Assistente de IA indisponível. Ative IMOBPLUS_AI_ENABLED=true no .env. '
                .'Em local, use IMOBPLUS_AI_MOCK_IN_LOCAL=true ou configure IMOBPLUS_OPENAI_API_KEY.',
            );
        }
    }

    private function assertWithinDailyLimit(?int $imobiliariaId): void
    {
        if (! $imobiliariaId) {
            return;
        }

        $limit = (int) config('imobplus.ai.daily_limit_per_tenant', 100);
        $key = "ai_usage:{$imobiliariaId}:".now()->toDateString();
        $count = (int) Cache::get($key, 0);

        if ($count >= $limit) {
            throw new AiServiceException('Limite diário de uso da IA atingido para sua imobiliária. Tente novamente amanhã.');
        }

        Cache::put($key, $count + 1, now()->endOfDay());
    }

    private function storeMessage(User $user, string $role, string $content, ?string $contexto): void
    {
        AiAssistantMessage::query()->create([
            'imobiliaria_id' => TenantContext::id() ?? $user->imobiliaria_id,
            'user_id' => $user->id,
            'role' => $role,
            'content' => $content,
            'contexto' => $contexto,
        ]);
    }

    private function systemPrompt(User $user, ?string $contexto): string
    {
        $imobiliaria = TenantContext::get();
        $nome = $imobiliaria?->nome ?? 'imobiliária';

        $stats = '';
        if ($imobiliaria) {
            $imoveis = Imovel::query()->count();
            $imoveisPublicados = Imovel::query()->whereNotNull('publicado_em')->count();
            $leadsAbertos = Lead::query()
                ->whereNotIn('estagio', ['fechado', 'perdido'])
                ->count();
            $leadsNovos = Lead::query()->where('estagio', 'novo')->count();
            $visitasSemana = \App\Models\Visita::query()
                ->where('agendada_para', '>=', now())
                ->where('agendada_para', '<=', now()->addDays(7))
                ->count();
            $usage = AiUsageLogger::usageForTenant($imobiliaria->id);
            $stats = " Resumo atual: {$imoveis} imóveis ({$imoveisPublicados} publicados), "
                ."{$leadsAbertos} leads em aberto ({$leadsNovos} novos), {$visitasSemana} visitas esta semana. "
                ."Uso IA hoje: {$usage['hoje']}/".config('imobplus.ai.daily_limit_per_tenant', 100).'.';
        }

        $base = "Você é o assistente Imob+ da {$nome}. Ajude corretores e gestores com CRM imobiliário, "
            .'cadastro de imóveis, leads, visitas e boas práticas de vendas. Responda em português brasileiro, '
            .'de forma objetiva e prática, com listas quando útil. Não invente dados do sistema; se não souber, '
            .'indique o menu correto do painel (Imóveis, Leads, Visitas, Relatórios).'.$stats;

        if ($contexto) {
            $base .= " Contexto atual da página: {$contexto}.";
        }

        $base .= ' Usuário: '.$user->name.'.';

        return $base;
    }

    /**
     * @param  array<string, mixed>  $dados
     */
    private function formatImovelData(array $dados): string
    {
        $lines = [];

        foreach ([
            'titulo' => 'Título',
            'tipo' => 'Tipo',
            'finalidade' => 'Finalidade',
            'valor' => 'Valor',
            'area_m2' => 'Área m²',
            'quartos' => 'Quartos',
            'banheiros' => 'Banheiros',
            'vagas' => 'Vagas',
            'cidade' => 'Cidade',
            'bairro' => 'Bairro',
            'uf' => 'UF',
            'caracteristicas' => 'Características',
        ] as $key => $label) {
            if (! empty($dados[$key])) {
                $value = is_array($dados[$key]) ? implode(', ', $dados[$key]) : $dados[$key];
                $lines[] = "{$label}: {$value}";
            }
        }

        return implode("\n", $lines) ?: 'Sem dados detalhados';
    }

    /**
     * @return array<string, mixed>
     */
    private function imovelToArray(Imovel $imovel): array
    {
        return [
            'titulo' => $imovel->titulo,
            'tipo' => $imovel->tipo?->label(),
            'finalidade' => $imovel->finalidade?->label(),
            'valor' => Money::format($imovel->valor),
            'area_m2' => $imovel->area_m2,
            'quartos' => $imovel->quartos,
            'banheiros' => $imovel->banheiros,
            'vagas' => $imovel->vagas,
            'cidade' => $imovel->cidade,
            'bairro' => $imovel->bairro,
            'uf' => $imovel->endereco['uf'] ?? null,
            'caracteristicas' => $imovel->caracteristicasItens(),
        ];
    }

    private function extractJson(string $raw): string
    {
        if (preg_match('/\{[\s\S]*\}/', $raw, $matches)) {
            return $matches[0];
        }

        return $raw;
    }
}
