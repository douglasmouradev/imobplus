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

    <section class="mt-10">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Histórico de interações</h2>

            @if ($lead->interacoes->isNotEmpty())
                <ol class="mt-6 space-y-4">
                    @foreach ($lead->interacoes as $interacao)
                        <li class="border-l-2 border-accent/30 pl-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                                <x-ui.badge>{{ \App\Enums\LeadInteracaoTipo::from($interacao->tipo)->label() }}</x-ui.badge>
                                <span>{{ $interacao->realizada_em->format('d/m/Y H:i') }}</span>
                                @if ($interacao->user)
                                    <span>· {{ $interacao->user->name }}</span>
                                @endif
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm text-ink">{{ $interacao->conteudo }}</p>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="mt-4 text-sm text-ink-muted">Nenhuma interação registrada ainda.</p>
            @endif

            @can('update', $lead)
                <form method="POST" action="{{ route('painel.leads.interacoes.store', $lead) }}" class="mt-8 space-y-4 border-t border-border-subtle pt-6">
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
