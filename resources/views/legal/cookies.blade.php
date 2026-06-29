@extends('layouts.legal')

@section('title', 'Política de Cookies — '.config('imobplus.name'))

@section('content')
<article class="prose-legal">
    <h1 class="text-3xl sm:text-4xl">Política de Cookies</h1>
    <p class="mt-2 text-sm text-ink-muted">Versão {{ config('imobplus.legal_version') }}</p>

    <div class="mt-10 space-y-8 text-sm leading-relaxed text-ink-muted">
        <section>
            <h2 class="text-lg font-medium text-ink">O que são cookies</h2>
            <p class="mt-3">
                Cookies são pequenos arquivos armazenados no seu navegador para lembrar preferências e manter sessões ativas.
                Também utilizamos armazenamento local (localStorage) para registrar sua escolha sobre cookies.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">Cookies que utilizamos</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[480px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-border-subtle">
                            <th class="py-2 pr-4 font-medium text-ink">Nome / tipo</th>
                            <th class="py-2 pr-4 font-medium text-ink">Finalidade</th>
                            <th class="py-2 font-medium text-ink">Duração</th>
                        </tr>
                    </thead>
                    <tbody class="text-ink-muted">
                        <tr class="border-b border-border-subtle">
                            <td class="py-3 pr-4">Sessão Laravel</td>
                            <td class="py-3 pr-4">Autenticação e segurança (login, CSRF)</td>
                            <td class="py-3">Sessão / configurável</td>
                        </tr>
                        <tr class="border-b border-border-subtle">
                            <td class="py-3 pr-4">XSRF-TOKEN</td>
                            <td class="py-3 pr-4">Proteção contra falsificação de requisições</td>
                            <td class="py-3">Sessão</td>
                        </tr>
                        <tr class="border-b border-border-subtle">
                            <td class="py-3 pr-4">imobplus_cookie_consent</td>
                            <td class="py-3 pr-4">Registra aceite do aviso de cookies (localStorage)</td>
                            <td class="py-3">Indeterminado</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">Recursos de terceiros</h2>
            <p class="mt-3">
                Carregamos fontes tipográficas do Google Fonts, o que pode resultar no envio do seu endereço IP ao Google.
                Não utilizamos cookies de publicidade ou analytics de terceiros na versão atual da plataforma.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">Como gerenciar</h2>
            <p class="mt-3">
                Cookies essenciais são necessários para login e envio de formulários.
                Você pode limpar cookies nas configurações do navegador a qualquer momento.
                Ao recusar cookies não essenciais, o aviso permanecerá visível até sua escolha.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">Mais informações</h2>
            <p class="mt-3">
                Consulte nossa <a href="{{ route('legal.privacidade') }}" class="text-accent hover:underline">Política de Privacidade</a>
                ou escreva para
                <a href="mailto:{{ config('imobplus.privacy_email') }}" class="text-accent hover:underline">{{ config('imobplus.privacy_email') }}</a>.
            </p>
        </section>
    </div>
</article>
@endsection
