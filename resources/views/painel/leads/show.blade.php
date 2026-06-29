@extends('layouts.painel')

@section('title', $lead->nome)

@section('content')
@php use App\Support\PlanFeatures; @endphp
<div class="mx-auto max-w-4xl">
    <div class="ui-detail-header">
        <div class="min-w-0">
            <a href="{{ route('painel.leads.index') }}" class="text-sm text-ink-muted">← Leads</a>
            <h1>{{ $lead->nome }}</h1>
            <x-ui.badge variant="accent" class="mt-3">{{ $lead->estagio->label() }}</x-ui.badge>
        </div>
        <div class="ui-action-row">
            @can('update', $lead)
                @if (PlanFeatures::has(auth()->user()->imobiliaria, 'agenda'))
                    <x-ui.button :href="route('painel.visitas.create', ['lead_id' => $lead->id, 'imovel_id' => $lead->imovel_id])" variant="secondary" size="sm">Agendar visita</x-ui.button>
                @endif
                @if (PlanFeatures::has(auth()->user()->imobiliaria, 'propostas'))
                    <x-ui.button :href="route('painel.propostas.create', ['lead_id' => $lead->id, 'imovel_id' => $lead->imovel_id])" variant="secondary" size="sm">Criar proposta</x-ui.button>
                @endif
                @unless ($lead->cliente_id)
                    <form method="POST" action="{{ route('painel.leads.convert', $lead) }}">
                        @csrf
                        <x-ui.button type="submit" variant="secondary" size="sm">Converter em cliente</x-ui.button>
                    </form>
                @else
                    <x-ui.button :href="route('painel.clientes.show', $lead->cliente_id)" variant="secondary" size="sm">Ver cliente</x-ui.button>
                @endunless
                <x-ui.button :href="route('painel.leads.edit', $lead)" variant="secondary" size="sm">Editar</x-ui.button>
            @endcan
            @can('delete', $lead)
                <form method="POST" action="{{ route('painel.leads.anonymize', $lead) }}"
                    data-confirm="Anonimizar dados pessoais deste lead?">
                    @csrf
                    <x-ui.button type="submit" variant="ghost" size="sm">Anonimizar (LGPD)</x-ui.button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Contato</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">E-mail</dt><dd class="text-right">{{ $lead->email ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Telefone</dt><dd class="text-right">{{ $lead->telefone ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Origem</dt><dd class="text-right">{{ $lead->origem->label() }}</dd></div>
                @if ($lead->consentimento_at)
                    <div class="flex justify-between gap-4"><dt class="text-ink-muted">Consentimento</dt><dd class="text-right">{{ $lead->consentimento_at->format('d/m/Y H:i') }}</dd></div>
                @endif
            </dl>
        </x-ui.card>
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Vínculos</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Cliente</dt><dd class="text-right">{{ $lead->cliente?->nome ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Imóvel</dt><dd class="text-right">{{ $lead->imovel?->titulo ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Corretor</dt><dd class="text-right">{{ $lead->corretor?->name ?? '—' }}</dd></div>
            </dl>
        </x-ui.card>
        @if ($lead->observacoes)
            <x-ui.card class="lg:col-span-2">
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Observações</h2>
                <p class="mt-4 whitespace-pre-line text-sm text-ink-muted">{{ $lead->observacoes }}</p>
            </x-ui.card>
        @endif
    </div>

    @if (\App\Services\Ai\AiAssistantService::isAvailable())
        <x-ui.card class="mt-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Assistente de IA</h2>
                    <p class="mt-1 text-sm text-ink-muted">Sugestão de mensagem e score de engajamento para este lead.</p>
                </div>
                <button
                    type="button"
                    data-ai-lead-sugestao
                    data-url="{{ route('assistente.leads.sugestao', $lead) }}"
                    class="rounded-lg border border-accent/30 bg-accent/5 px-4 py-2 text-sm font-medium text-accent hover:bg-accent/10"
                >
                    Analisar lead com IA
                </button>
            </div>
            <div id="ai-lead-sugestao-result" class="mt-4 hidden rounded-lg bg-surface p-4"></div>
        </x-ui.card>
    @endif

    @if ($lead->telefone)
        <x-ui.card class="mt-6" data-lead-whatsapp data-send-url="{{ route('painel.leads.whatsapp', $lead) }}">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">WhatsApp</h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        @if ($whatsappApiEnabled)
                            Envio via API Evolution configurada. Caso falhe, abre o link do WhatsApp.
                        @else
                            Registra interação e abre conversa no WhatsApp Web.
                        @endif
                    </p>
                </div>
                @if ($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="text-sm font-medium text-accent hover:underline">Abrir chat</a>
                @endif
            </div>
            <div class="mt-4 space-y-3">
                <textarea name="mensagem" rows="4" class="ui-input w-full" placeholder="Mensagem para o lead…">{{ old('mensagem', $lead->imobiliaria?->config('mensagem_whatsapp')) }}</textarea>
                <x-ui.button type="button" data-whatsapp-send size="sm">Enviar WhatsApp</x-ui.button>
            </div>
        </x-ui.card>
    @endif

    <section class="mt-10">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Linha do tempo</h2>

            @if ($timeline->isNotEmpty())
                <ol class="mt-6 space-y-4">
                    @foreach ($timeline as $evento)
                        <li class="border-l-2 border-accent/30 pl-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                                <x-ui.badge>{{ $evento['label'] }}</x-ui.badge>
                                <span>{{ $evento['data']?->format('d/m/Y H:i') }}</span>
                                @if ($evento['usuario'])
                                    <span>· {{ $evento['usuario'] }}</span>
                                @endif
                            </div>
                            @if (! empty($evento['conteudo']))
                                <p class="mt-2 text-sm text-ink-muted">{{ $evento['conteudo'] }}</p>
                            @endif
                            @if (! empty($evento['url']))
                                <a href="{{ $evento['url'] }}" class="mt-1 inline-block text-sm text-accent hover:underline">Ver detalhes</a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="mt-4 text-sm text-ink-muted">Nenhum evento registrado.</p>
            @endif
        </x-ui.card>
    </section>

    <section class="mt-10">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Registrar interação</h2>

            @can('update', $lead)
                <form method="POST" action="{{ route('painel.leads.interacoes.store', $lead) }}" class="mt-6 space-y-4">
                    @csrf
                    <x-ui.select name="tipo" label="Tipo">
                        @foreach ($tiposInteracao as $tipo)
                            <option value="{{ $tipo->value }}">{{ $tipo->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.textarea name="conteudo" label="Registro" rows="3" required placeholder="Descreva o contato ou anotação…" />
                    <x-ui.button type="submit" size="sm">Registrar interação</x-ui.button>
                </form>
            @endcan
        </x-ui.card>
    </section>
</div>
@endsection
