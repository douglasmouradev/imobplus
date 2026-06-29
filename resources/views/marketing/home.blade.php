@extends('layouts.marketing')

@section('title', config('imobplus.name').' — SaaS imobiliário premium')
@section('meta_description', 'Plataforma SaaS para imobiliárias: CRM, gestão de imóveis, equipe e site público com trial gratuito.')

@push('meta')
    <link rel="canonical" href="{{ url('/') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('imobplus.name') }} — SaaS imobiliário premium">
    <meta property="og:description" content="Gestão imobiliária moderna com CRM, site público e multi-tenant. Trial grátis por {{ config('imobplus.trial_days', 14) }} dias.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">
    @php
        echo json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => config('imobplus.name'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'BRL',
                'description' => 'Trial gratuito de '.config('imobplus.trial_days', 14).' dias',
            ],
            'url' => url('/'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @endphp
    </script>
@endpush

@section('content')
@php
    use App\Support\PlanFeatures;
    $trialDays = config('imobplus.trial_days', 14);
@endphp

{{-- Hero --}}
<section class="ui-landing-hero">
    <div class="ui-landing-container pb-16 pt-10 sm:pb-24 sm:pt-16">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="max-w-xl" data-reveal>
                <x-ui.badge variant="accent" class="mb-6">Trial grátis por {{ $trialDays }} dias</x-ui.badge>
                <h1 class="text-4xl leading-[1.12] sm:text-5xl lg:text-[3.25rem]">
                    Gestão imobiliária com a sobriedade que o mercado premium exige.
                </h1>
                <p class="mt-6 text-base leading-relaxed text-ink-muted sm:text-lg">
                    Imóveis, clientes, leads e equipe em uma plataforma multi-tenant — com site público, CRM, notificações e cobrança via Stripe integrados.
                </p>
                <div class="ui-action-row mt-8">
                    @auth
                        <x-ui.button
                            :href="auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('painel.dashboard')"
                            size="lg"
                        >
                            Ir para o painel
                        </x-ui.button>
                        @unless(auth()->user()->isSuperAdmin())
                            <x-ui.button :href="route('billing.index')" variant="secondary" size="lg">
                                Assinatura
                            </x-ui.button>
                        @endunless
                    @else
                        <x-ui.button :href="route('onboarding.signup')" size="lg">Criar conta gratuita</x-ui.button>
                        <x-ui.button :href="route('login')" variant="secondary" size="lg">Já sou cliente</x-ui.button>
                    @endauth
                </div>
                <p class="mt-4 text-xs text-ink-muted">Sem cartão de crédito · Cancele quando quiser</p>
            </div>

            {{-- Mockup do painel --}}
            <div class="relative mx-auto w-full max-w-lg lg:max-w-none" data-reveal style="transition-delay: 120ms">
                <div class="ui-landing-mockup">
                    <div class="flex items-center gap-2 border-b border-border-subtle bg-surface/80 px-4 py-3">
                        <span class="h-2.5 w-2.5 rounded-full bg-danger/60"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/60"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-accent/40"></span>
                        <span class="ml-2 text-xs text-ink-muted">alpha-imoveis.{{ config('imobplus.domain') }}</span>
                    </div>
                    <div class="flex min-h-[280px]">
                        <div class="hidden w-14 shrink-0 border-r border-border-subtle bg-sidebar sm:block">
                            <div class="mx-auto mt-4 h-8 w-8 rounded-lg bg-white/10"></div>
                            <div class="mt-6 space-y-2 px-2">
                                <div class="h-2 rounded bg-white/20"></div>
                                <div class="h-2 rounded bg-white/10"></div>
                                <div class="h-2 rounded bg-white/10"></div>
                            </div>
                        </div>
                        <div class="grid flex-1 gap-3 p-4 sm:grid-cols-2 sm:p-5">
                        <div class="rounded-lg bg-surface p-4">
                            <p class="text-xs text-ink-muted">Imóveis ativos</p>
                            <p class="ui-stat-value mt-1 text-2xl">24</p>
                        </div>
                        <div class="rounded-lg bg-surface p-4">
                            <p class="text-xs text-ink-muted">Leads abertos</p>
                            <p class="ui-stat-value mt-1 text-2xl">12</p>
                        </div>
                        <div class="rounded-lg bg-accent-soft p-4 sm:col-span-2">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-xs font-medium text-accent">Novo lead</p>
                                    <p class="mt-1 text-sm font-medium">Maria Silva — Apartamento Jardins</p>
                                </div>
                                <x-ui.badge variant="accent">Novo</x-ui.badge>
                            </div>
                        </div>
                        <div class="space-y-2 sm:col-span-2">
                            <div class="flex items-center gap-3 rounded-lg border border-border-subtle p-3">
                                <div class="h-10 w-10 shrink-0 rounded-lg bg-border-subtle"></div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium">Cobertura Vista Mar</p>
                                    <p class="text-xs text-ink-muted">Venda · Jardins</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 rounded-lg border border-border-subtle p-3">
                                <div class="h-10 w-10 shrink-0 rounded-lg bg-border-subtle"></div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium">Studio Centro</p>
                                    <p class="text-xs text-ink-muted">Aluguel · Centro</p>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-3 -right-3 -z-10 hidden h-full w-full rounded-2xl bg-accent/10 sm:block"></div>
            </div>
        </div>
    </div>
</section>

{{-- Métricas --}}
<section class="border-y border-border-subtle bg-white">
    <div class="ui-landing-container grid gap-8 py-10 sm:grid-cols-3 sm:py-12">
        <div class="text-center sm:text-left">
            <p class="ui-stat-value text-3xl">Multi-tenant</p>
            <p class="mt-1 text-sm text-ink-muted">Cada imobiliária com subdomínio e dados isolados</p>
        </div>
        <div class="text-center sm:text-left">
            <p class="ui-stat-value text-3xl">{{ $trialDays }} dias</p>
            <p class="mt-1 text-sm text-ink-muted">De trial gratuito para testar sem compromisso</p>
        </div>
        <div class="text-center sm:text-left">
            <p class="ui-stat-value text-3xl">CRM + Site</p>
            <p class="mt-1 text-sm text-ink-muted">Pipeline de leads e vitrine pública integrados</p>
        </div>
    </div>
</section>

{{-- Social proof --}}
<section class="border-b border-border-subtle bg-surface/50">
    <div class="ui-landing-container py-8 sm:py-10" data-reveal>
        <p class="text-center text-xs font-medium uppercase tracking-[0.2em] text-ink-muted">Confiado por imobiliárias de alto padrão</p>
        <div class="ui-landing-logos mt-6">
            <span>Alpha Imóveis</span>
            <span>Vista Mar Realty</span>
            <span>Jardins Premium</span>
            <span>Horizonte Urbano</span>
            <span>Lago Sul Properties</span>
        </div>
    </div>
</section>

{{-- Recursos --}}
<section id="recursos" class="scroll-mt-24">
    <div class="ui-landing-container py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Recursos</p>
            <h2 class="mt-4 text-3xl sm:text-4xl">Tudo que sua imobiliária precisa, em um só lugar</h2>
            <p class="mt-4 text-ink-muted">Do cadastro do imóvel ao fechamento do lead — com controle de equipe e assinatura recorrente.</p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Imóveis', 'Cadastro completo com fotos, filtros e publicação no site público.', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['CRM de leads', 'Kanban por estágio, timeline de interações e conversão em cliente.', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['Site público', 'Vitrine por subdomínio com listagem, detalhe e formulário de contato.', 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
                ['Equipe & papéis', 'Dono, gerente e corretor com permissões e limites por plano.', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                ['Notificações', 'Alertas por e-mail quando novos leads chegam pelo site.', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                ['Stripe integrado', 'Planos, trial, checkout e portal do cliente em poucos cliques.', 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ] as [$titulo, $desc, $path])
                <x-ui.card class="p-6 transition hover:border-accent/20" data-reveal style="transition-delay: {{ $loop->index * 60 }}ms">
                    <div class="ui-landing-feature-icon">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium">{{ $titulo }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $desc }}</p>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</section>

{{-- Comparativo --}}
<section class="border-t border-border-subtle bg-white">
    <div class="ui-landing-container py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Por que Imob+</p>
            <h2 class="mt-4 text-3xl sm:text-4xl">Menos ferramentas soltas, mais fechamentos</h2>
            <p class="mt-4 text-ink-muted">Substitua planilhas, CRMs genéricos e sites desconectados por uma operação integrada.</p>
        </div>

        <div class="ui-landing-comparison mt-12" data-reveal style="transition-delay: 100ms">
            <table>
                <thead>
                    <tr>
                        <th>Recurso</th>
                        <th>Planilhas + site avulso</th>
                        <th>{{ config('imobplus.name') }}</th>
                    </tr>
                </thead>
                <tbody class="text-ink-muted">
                    @foreach ([
                        ['CRM kanban por estágio', 'Manual ou inexistente', 'Incluso'],
                        ['Site público sincronizado', 'Atualização manual', 'Automático'],
                        ['Multi-usuário com papéis', 'Compartilhamento caótico', 'Dono, gerente, corretor'],
                        ['Dados isolados por imobiliária', 'Risco de vazamento', 'Multi-tenant nativo'],
                        ['Assinatura e trial', 'Cobrança separada', 'Stripe integrado'],
                    ] as [$recurso, $legado, $imob])
                        <tr>
                            <td class="font-medium text-ink">{{ $recurso }}</td>
                            <td>{{ $legado }}</td>
                            <td class="font-medium text-accent">{{ $imob }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Como funciona --}}
<section id="como-funciona" class="scroll-mt-24 border-t border-border-subtle bg-white">
    <div class="ui-landing-container py-16 sm:py-24">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Como funciona</p>
                <h2 class="mt-4 text-3xl sm:text-4xl">Do cadastro ao primeiro lead em minutos</h2>
                <p class="mt-4 text-ink-muted">Sem instalação, sem servidor próprio. Sua imobiliária no ar com subdomínio exclusivo.</p>
            </div>
            <div class="space-y-8">
                <div class="ui-landing-step">
                    <span class="ui-landing-step-num">1</span>
                    <h3 class="text-lg font-medium">Crie sua conta</h3>
                    <p class="mt-1 text-sm text-ink-muted">Escolha seu subdomínio, cadastre a imobiliária e convide a equipe.</p>
                </div>
                <div class="ui-landing-step">
                    <span class="ui-landing-step-num">2</span>
                    <h3 class="text-lg font-medium">Publique imóveis</h3>
                    <p class="mt-1 text-sm text-ink-muted">Adicione fotos, defina corretores e publique na vitrine automática.</p>
                </div>
                <div class="ui-landing-step">
                    <span class="ui-landing-step-num">3</span>
                    <h3 class="text-lg font-medium">Converta leads</h3>
                    <p class="mt-1 text-sm text-ink-muted">Receba contatos do site, acompanhe no kanban e feche negócios.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Planos --}}
@if ($planos->isNotEmpty())
<section id="planos" class="scroll-mt-24">
    <div class="ui-landing-container py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Planos</p>
            <h2 class="mt-4 text-3xl sm:text-4xl">Planos para cada etapa da sua operação</h2>
            <p class="mt-4 text-ink-muted">Todos os planos incluem {{ $trialDays }} dias de trial. Escale conforme sua operação cresce.</p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ($planos as $plano)
                <x-ui.card @class([
                    'flex flex-col p-6 sm:p-8',
                    'ui-landing-pricing-popular' => $plano->slug === 'profissional',
                ])>
                    @if ($plano->slug === 'profissional')
                        <x-ui.badge variant="accent" class="mb-4 self-start">Mais popular</x-ui.badge>
                    @endif
                    <h3 class="text-xl">{{ $plano->nome }}</h3>
                    <p class="mt-2 text-sm text-ink-muted">{{ $plano->descricao }}</p>
                    <p class="ui-stat-value mt-4 text-3xl">
                        R$ {{ number_format($plano->preco_mensal, 0, ',', '.') }}
                        <span class="text-base font-sans font-normal text-ink-muted">/mês</span>
                    </p>
                    <ul class="mt-6 flex-1 space-y-3 text-sm text-ink-muted">
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Até {{ number_format($plano->limite_imoveis, 0, ',', '.') }} imóveis
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Até {{ $plano->limite_usuarios }} usuários
                        </li>
                        @foreach ($plano->recursos ?? [] as $recurso)
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                {{ PlanFeatures::label($recurso) }}
                            </li>
                        @endforeach
                    </ul>
                    <x-ui.button
                        :href="route('onboarding.signup', ['plano' => $plano->slug])"
                        :variant="$plano->slug === 'profissional' ? 'primary' : 'secondary'"
                        class="mt-8 w-full"
                    >
                        Começar trial
                    </x-ui.button>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Depoimentos --}}
<section class="border-t border-border-subtle bg-surface/40">
    <div class="ui-landing-container py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Depoimentos</p>
            <h2 class="mt-4 text-3xl sm:text-4xl">Quem usa, recomenda</h2>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['Marina Costa', 'Diretora, Alpha Imóveis', 'Centralizamos imóveis, leads e equipe em um único painel. O site público passou a gerar contatos qualificados todos os dias.'],
                ['Ricardo Mendes', 'Gerente comercial, Vista Mar', 'O kanban de leads mudou nossa rotina. Sabemos exatamente quem precisa de follow-up e nada se perde no WhatsApp.'],
                ['Camila Rocha', 'Corretora, Jardins Premium', 'Interface limpa e rápida. Cadastro de imóvel com fotos e publicação no site em minutos — sem depender de TI.'],
            ] as [$nome, $cargo, $texto])
                <article class="ui-landing-testimonial" data-reveal style="transition-delay: {{ $loop->index * 80 }}ms">
                    <p class="flex-1 text-sm leading-relaxed text-ink-muted">"{{ $texto }}"</p>
                    <div class="mt-6 border-t border-border-subtle pt-4">
                        <p class="text-sm font-medium text-ink">{{ $nome }}</p>
                        <p class="text-xs text-ink-muted">{{ $cargo }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="scroll-mt-24">
    <div class="ui-landing-container py-16 sm:py-24">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-start">
            <div data-reveal>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">FAQ</p>
                <h2 class="mt-4 text-3xl sm:text-4xl">Perguntas frequentes</h2>
                <p class="mt-4 text-ink-muted">Tudo o que você precisa saber antes de começar o trial.</p>
                <x-ui.button :href="route('onboarding.signup')" class="mt-8">Começar trial grátis</x-ui.button>
            </div>
            <x-ui.card class="p-2 sm:p-4" data-reveal style="transition-delay: 120ms">
                <x-ui.faq-item
                    question="Preciso de cartão de crédito para o trial?"
                    answer="Não. O trial de {{ $trialDays }} dias é gratuito e não exige cartão. Você só informa dados de pagamento quando decidir assinar um plano."
                />
                <x-ui.faq-item
                    question="Cada imobiliária tem site próprio?"
                    answer="Sim. Ao criar a conta você escolhe um subdomínio exclusivo (ex: alpha-imoveis) com vitrine pública, listagem de imóveis e formulário de contato integrado ao CRM."
                />
                <x-ui.faq-item
                    question="Posso convidar corretores e gerentes?"
                    answer="Sim. Cada plano define limites de usuários. Donos e gerentes gerenciam a equipe com papéis e permissões distintas."
                />
                <x-ui.faq-item
                    question="Os dados estão seguros (LGPD)?"
                    answer="Sim. Oferecemos política de privacidade, termos de uso, consentimento no cadastro, exportação de dados e exclusão de conta conforme a LGPD."
                />
                <x-ui.faq-item
                    question="Como funciona a cobrança?"
                    answer="Planos mensais via Stripe. Durante o trial você usa todos os recursos do plano escolhido. Após o período, assine para continuar ou cancele sem multa."
                />
            </x-ui.card>
        </div>
    </div>
</section>

{{-- CTA final --}}
<section class="ui-landing-container pb-16 pt-4 sm:pb-24">
    <div class="ui-landing-cta">
        <h2 class="text-2xl text-white sm:text-3xl">Pronto para modernizar sua imobiliária?</h2>
        <p class="mx-auto mt-4 max-w-lg text-white/70">
            Junte-se às imobiliárias que já centralizaram imóveis, leads e equipe em uma plataforma pensada para o mercado premium.
        </p>
        <div class="ui-action-row mt-8 justify-center">
            @auth
                <x-ui.button
                    :href="auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('painel.dashboard')"
                    size="lg"
                    class="!bg-white !text-ink hover:!bg-white/90"
                >
                    Acessar painel
                </x-ui.button>
            @else
                <x-ui.button
                    :href="route('onboarding.signup')"
                    size="lg"
                    class="!bg-white !text-ink hover:!bg-white/90"
                >
                    Criar conta grátis
                </x-ui.button>
                <x-ui.button
                    :href="route('login')"
                    variant="ghost"
                    size="lg"
                    class="!text-white hover:!bg-white/10"
                >
                    Fazer login
                </x-ui.button>
            @endauth
        </div>
    </div>
</section>
@endsection
