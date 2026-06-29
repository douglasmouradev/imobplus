@extends('layouts.painel')

@php use Illuminate\Support\Str; @endphp

@section('title', 'Webhooks')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Webhooks outbound">
        <x-slot:actions>
            <x-ui.button :href="route('painel.integracoes.webhooks.create')" size="sm">Novo webhook</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card :padding="false" class="overflow-hidden">
        <table class="w-full text-sm">
            <thead class="border-b bg-surface/50 text-ink-muted"><tr><th class="px-6 py-3 text-left">URL</th><th class="px-6 py-3 text-left">Entregas</th><th class="px-6 py-3"></th></tr></thead>
            <tbody class="divide-y">
                @forelse ($webhooks as $webhook)
                    <tr>
                        <td class="px-6 py-4"><a href="{{ route('painel.integracoes.webhooks.show', $webhook) }}" class="font-medium hover:text-accent">{{ Str::limit($webhook->url, 50) }}</a></td>
                        <td class="px-6 py-4">{{ $webhook->deliveries_count }}</td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('painel.integracoes.webhooks.destroy', $webhook) }}" class="inline" data-confirm="Remover webhook?">@csrf @method('DELETE')<x-ui.button type="submit" variant="ghost" size="sm">Excluir</x-ui.button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-6 py-10 text-center text-ink-muted">Nenhum webhook.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>
</div>
@endsection
