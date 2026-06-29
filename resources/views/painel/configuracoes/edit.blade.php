@extends('layouts.painel')

@section('title', 'Configurações — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-2xl">
    <x-ui.page-header title="Configurações da imobiliária" description="Personalize contato e mensagens do site público." />

    <form method="POST" action="{{ route('painel.configuracoes.update') }}" class="space-y-5" enctype="multipart/form-data">
        @csrf @method('PUT')

        <x-ui.card class="space-y-5 p-6">
            <x-ui.input name="whatsapp" label="WhatsApp (com DDD)" value="{{ old('whatsapp', $config['whatsapp'] ?? $imobiliaria->telefone) }}" placeholder="11999999999" hint="Usado no botão WhatsApp do site público." />
            <x-ui.input name="slogan" label="Slogan" value="{{ old('slogan', $config['slogan'] ?? '') }}" placeholder="Seu parceiro imobiliário de confiança" />
            <x-ui.textarea name="mensagem_whatsapp" label="Mensagem padrão do WhatsApp" rows="3">{{ old('mensagem_whatsapp', $config['mensagem_whatsapp'] ?? 'Olá! Tenho interesse em um imóvel.') }}</x-ui.textarea>
            <x-ui.input name="cor_primaria" type="color" label="Cor primária do site" value="{{ old('cor_primaria', $config['cor_primaria'] ?? '#2d6a5e') }}" hint="Usada em botões e destaques do site público." />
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
            @if (\App\Support\PlanFeatures::has($imobiliaria, 'api'))
                <x-ui.input name="dominio_custom" label="Domínio customizado (Enterprise)" value="{{ old('dominio_custom', $imobiliaria->dominio_custom) }}" placeholder="www.suaimobiliaria.com.br" hint="Aponte o DNS A/CNAME para este servidor. SSL via certificado do domínio." />
            @endif
        </x-ui.card>

        <div class="ui-action-row">
            <x-ui.button type="submit">Salvar</x-ui.button>
        </div>
    </form>
</div>
@endsection
