@extends('layouts.painel')

@section('title', 'Configurações — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-2xl">
    <x-ui.page-header title="Configurações da imobiliária" description="Personalize contato, site público e segurança." />

    <form method="POST" action="{{ route('painel.configuracoes.update') }}" class="space-y-5" enctype="multipart/form-data">
        @csrf @method('PUT')

        <x-ui.card class="space-y-5 p-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">WhatsApp API (Evolution)</h2>
            <p class="text-xs text-ink-muted">Configure no .env: IMOBPLUS_WHATSAPP_DRIVER=evolution. Webhook: {{ route('webhooks.whatsapp.evolution') }}?imobiliaria={{ $imobiliaria->id }}</p>
            <x-ui.input name="whatsapp" label="WhatsApp (com DDD)" value="{{ old('whatsapp', $config['whatsapp'] ?? $imobiliaria->telefone) }}" placeholder="11999999999" hint="Usado no botão WhatsApp do site público." />
            <x-ui.input name="slogan" label="Slogan" value="{{ old('slogan', $config['slogan'] ?? '') }}" placeholder="Seu parceiro imobiliário de confiança" />
            <x-ui.textarea name="mensagem_whatsapp" label="Mensagem padrão do WhatsApp" rows="3">{{ old('mensagem_whatsapp', $config['mensagem_whatsapp'] ?? 'Olá! Tenho interesse em um imóvel.') }}</x-ui.textarea>
            <x-ui.textarea name="sobre_texto" label="Texto da página Sobre" rows="5">{{ old('sobre_texto', $config['sobre_texto'] ?? '') }}</x-ui.textarea>
            <x-ui.input name="cor_primaria" type="color" label="Cor primária do site" value="{{ old('cor_primaria', $config['cor_primaria'] ?? '#2d6a5e') }}" />
            <div>
                <label class="ui-label">Logo da imobiliária</label>
                @if (! empty($config['logo_path']))
                    <img src="{{ route('painel.configuracoes.logo') }}" alt="Logo" class="mb-3 h-16 w-auto rounded border border-border-subtle bg-white p-2">
                    <label class="flex items-center gap-2 text-sm text-ink-muted">
                        <input type="checkbox" name="remover_logo" value="1" class="rounded border-border"> Remover logo atual
                    </label>
                @endif
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="ui-input mt-2">
            </div>
        </x-ui.card>

        <x-ui.card class="space-y-5 p-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">CRM e segurança</h2>
            <label class="flex items-center gap-2 text-sm">
                <input type="hidden" name="lead_round_robin" value="0">
                <input type="checkbox" name="lead_round_robin" value="1" @checked(old('lead_round_robin', $config['lead_round_robin'] ?? true)) class="rounded border-border">
                Distribuir leads automaticamente (round-robin entre corretores)
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="hidden" name="require_2fa" value="0">
                <input type="checkbox" name="require_2fa" value="1" @checked(old('require_2fa', $config['require_2fa'] ?? false)) class="rounded border-border">
                Exigir 2FA para donos e gerentes
            </label>
            @if (\App\Support\PlanFeatures::has($imobiliaria, 'api'))
                <x-ui.input name="api_allowed_ips" label="IPs permitidos na API (vírgula)" value="{{ old('api_allowed_ips', implode(', ', $config['api_allowed_ips'] ?? [])) }}" placeholder="203.0.113.10, 198.51.100.2" hint="Deixe vazio para permitir qualquer IP." />
                <x-ui.input name="portal_zap_api_key" label="Chave API ZAP Imóveis" value="{{ old('portal_zap_api_key', $config['portal_zap_api_key'] ?? '') }}" type="password" autocomplete="off" />
                <x-ui.input name="portal_zap_api_url" label="URL API ZAP (opcional)" value="{{ old('portal_zap_api_url', $config['portal_zap_api_url'] ?? '') }}" placeholder="https://api.zapimoveis.com.br/v1" hint="Padrão global: IMOBPLUS_ZAP_API_URL no .env" />
                <x-ui.input name="dominio_custom" label="Domínio customizado (Enterprise)" value="{{ old('dominio_custom', $imobiliaria->dominio_custom) }}" placeholder="www.suaimobiliaria.com.br" />
                <p class="text-xs text-ink-muted">Feed portais: <code>{{ route('site.feed', $imobiliaria->subdominio) }}</code></p>
            @endif
        </x-ui.card>

        <div class="ui-action-row">
            <x-ui.button type="submit">Salvar</x-ui.button>
        </div>
    </form>

    @if (\App\Support\PlanFeatures::has($imobiliaria, 'api') && $imobiliaria->dominio_custom)
        <x-ui.card class="mt-6 space-y-4 p-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Domínio customizado</h2>
            <p class="text-sm text-ink-muted">
                Status DNS:
                @if ($imobiliaria->dominio_custom_verified_at)
                    <span class="text-green-700">Verificado em {{ $imobiliaria->dominio_custom_verified_at->format('d/m/Y H:i') }}</span>
                @else
                    <span class="text-amber-700">Pendente — aponte A/CNAME para {{ parse_url(config('imobplus.platform_url'), PHP_URL_HOST) }}</span>
                @endif
            </p>
            <form method="POST" action="{{ route('painel.configuracoes.verify-domain') }}">
                @csrf
                <x-ui.button type="submit" variant="secondary" size="sm">Verificar DNS agora</x-ui.button>
            </form>
        </x-ui.card>
    @endif
</div>
@endsection
