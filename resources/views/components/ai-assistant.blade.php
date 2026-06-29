@php
    use App\Services\Ai\AiAssistantService;

    $available = AiAssistantService::isAvailable();
    $mockMode = AiAssistantService::isMockMode();
@endphp

<div
    id="ai-assistant-root"
    class="fixed bottom-4 right-4 z-50 flex flex-col items-end gap-3 sm:bottom-6 sm:right-6"
    data-available="{{ $available ? '1' : '0' }}"
    data-mode="{{ $mockMode ? 'local' : 'openai' }}"
    data-chat-url="{{ route('assistente.chat') }}"
    data-history-url="{{ route('assistente.historico') }}"
    data-csrf="{{ csrf_token() }}"
>
    <div
        id="ai-assistant-panel"
        class="hidden w-[min(100vw-2rem,26rem)] overflow-hidden rounded-2xl border border-border-subtle bg-white shadow-2xl"
        role="dialog"
        aria-label="Assistente Imob+"
    >
        <div class="flex items-center justify-between border-b border-border-subtle bg-accent px-4 py-3 text-white">
            <div>
                <p class="text-sm font-medium">Assistente Imob+</p>
                <p class="text-xs text-white/80">
                    @if ($mockMode)
                        Modo demonstração (local)
                    @elseif ($available)
                        Powered by OpenAI
                    @else
                        Indisponível
                    @endif
                </p>
            </div>
            <button type="button" data-ai-close class="rounded-lg p-1 text-white/90 hover:bg-white/10" aria-label="Fechar">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        @unless ($available)
            <div class="border-b border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                Ative no <code class="rounded bg-white/80 px-1">.env</code>:
                <code class="mt-1 block">IMOBPLUS_AI_ENABLED=true</code>
                e <code>IMOBPLUS_AI_MOCK_IN_LOCAL=true</code> ou configure sua chave OpenAI.
            </div>
        @endunless

        <div id="ai-assistant-messages" class="flex min-h-48 max-h-80 flex-col gap-3 overflow-y-auto p-4 text-sm"></div>

        <div class="border-t border-border-subtle p-3">
            <div class="mb-2 flex flex-wrap gap-1">
                <button type="button" data-ai-prompt="Como cadastrar e publicar um imóvel?" class="rounded-full bg-surface px-2 py-1 text-xs text-ink-muted hover:bg-accent/10 hover:text-accent" @disabled(! $available)>Publicar imóvel</button>
                <button type="button" data-ai-prompt="Dicas para converter leads em visitas" class="rounded-full bg-surface px-2 py-1 text-xs text-ink-muted hover:bg-accent/10 hover:text-accent" @disabled(! $available)>Converter leads</button>
            </div>
            <form id="ai-assistant-form" class="flex gap-2">
                <input
                    type="text"
                    name="message"
                    class="ui-input min-w-0 flex-1 py-2 text-sm"
                    placeholder="{{ $available ? 'Pergunte algo…' : 'IA desativada' }}"
                    maxlength="2000"
                    autocomplete="off"
                    @disabled(! $available)
                >
                <button type="submit" class="shrink-0 rounded-lg bg-accent px-3 py-2 text-sm font-medium text-white hover:opacity-90 disabled:opacity-50" @disabled(! $available)>
                    Enviar
                </button>
            </form>
        </div>
    </div>

    <button
        type="button"
        id="ai-assistant-toggle"
        class="flex h-14 w-14 items-center justify-center rounded-full bg-accent text-white shadow-lg ring-4 ring-white transition hover:scale-105 hover:shadow-xl"
        aria-label="Abrir assistente de IA"
        aria-expanded="false"
    >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>
        </svg>
    </button>
</div>
