@extends('layouts.legal')

@section('title', 'Direitos do Titular — '.config('imobplus.name'))

@section('content')
<article class="prose-legal">
    <h1 class="text-3xl sm:text-4xl">Direitos do Titular de Dados</h1>
    <p class="mt-2 text-sm text-ink-muted">Canal para exercer seus direitos previstos na LGPD</p>

    <div class="mt-10 space-y-8 text-sm leading-relaxed text-ink-muted">
        <section>
            <h2 class="text-lg font-medium text-ink">Quem deve usar este canal</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li><strong class="text-ink">Usuários da plataforma</strong> (donos, gerentes, corretores): preferencialmente pelo painel em Meu perfil → Privacidade.</li>
                <li><strong class="text-ink">Visitantes que enviaram contato</strong> pelo site de uma imobiliária: a imobiliária é a controladora; você também pode acionar nosso encarregado como operador.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">Direitos disponíveis</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Acesso e confirmação do tratamento;</li>
                <li>Correção de dados incompletos ou desatualizados;</li>
                <li>Anonimização, bloqueio ou eliminação de dados desnecessários;</li>
                <li>Portabilidade dos dados a outro fornecedor;</li>
                <li>Revogação do consentimento;</li>
                <li>Informação sobre compartilhamento com terceiros.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">Como solicitar</h2>
            <p class="mt-3">Envie e-mail para o encarregado com:</p>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Nome completo e e-mail utilizado no cadastro ou formulário;</li>
                <li>Descrição clara do pedido (acesso, correção, exclusão, etc.);</li>
                <li>Identificação da imobiliária, se aplicável (site visitado).</li>
            </ul>
            <p class="mt-4">
                <strong class="text-ink">Encarregado:</strong> {{ config('imobplus.dpo_name') }}<br>
                <strong class="text-ink">E-mail:</strong>
                <a href="mailto:{{ config('imobplus.privacy_email') }}" class="text-accent hover:underline">{{ config('imobplus.privacy_email') }}</a>
            </p>
            <p class="mt-3">Responderemos em prazo razoável, conforme a LGPD.</p>
        </section>

        @auth
            @unless(auth()->user()->isSuperAdmin())
                <section class="rounded-xl border border-accent/20 bg-accent-soft p-6">
                    <h2 class="text-lg font-medium text-ink">Acesso rápido (usuário logado)</h2>
                    <p class="mt-3">Exporte seus dados ou exclua sua conta diretamente no painel:</p>
                    <div class="ui-action-row mt-4">
                        <x-ui.button :href="route('painel.perfil')" size="sm">Ir para Meu perfil</x-ui.button>
                    </div>
                </section>
            @endunless
        @endauth
    </div>
</article>
@endsection
