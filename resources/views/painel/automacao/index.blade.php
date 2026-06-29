@extends('layouts.painel')

@section('title', 'Automação de leads')

@section('content')
<div class="mx-auto max-w-5xl space-y-8">
    <x-ui.page-header
        title="Automação de leads"
        description="Regras automáticas para atribuição, alertas e WhatsApp."
    />

    <x-ui.card class="overflow-hidden p-0">
        <div class="ui-card-header">
            <h2 class="text-base font-medium">Regras ativas</h2>
        </div>
        @if ($rules->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-ink-muted">Nenhuma regra configurada.</p>
        @else
            <div class="divide-y divide-border-subtle">
                @foreach ($rules as $rule)
                    <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4">
                        <div>
                            <p class="font-medium">{{ $rule->nome }}</p>
                            <p class="mt-1 text-sm text-ink-muted">
                                Quando: {{ str_replace('_', ' ', $rule->trigger_event) }}
                                → {{ str_replace('_', ' ', $rule->action) }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('painel.automacao.toggle', $rule) }}">
                            @csrf
                            @method('PATCH')
                            <x-ui.button type="submit" variant="{{ $rule->ativo ? 'secondary' : 'primary' }}" size="sm">
                                {{ $rule->ativo ? 'Desativar' : 'Ativar' }}
                            </x-ui.button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </x-ui.card>

    <x-ui.card class="overflow-hidden p-0">
        <div class="ui-card-header">
            <h2 class="text-base font-medium">Histórico recente</h2>
        </div>
        @if ($logs->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-ink-muted">Nenhuma ação automática registrada.</p>
        @else
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Lead</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap text-sm">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($log->lead)
                                        <a href="{{ route('painel.leads.show', $log->lead) }}" class="text-accent hover:underline">{{ $log->lead->nome }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-sm text-ink-muted">{{ str_replace('_', ' ', $log->action) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
