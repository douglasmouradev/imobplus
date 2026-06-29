@extends('layouts.legal')

@section('title', 'Termos de Uso — '.config('imobplus.name'))

@section('content')
<article class="prose-legal">
    <h1 class="text-3xl sm:text-4xl">Termos de Uso</h1>
    <p class="mt-2 text-sm text-ink-muted">Versão {{ config('imobplus.legal_version') }} · Última atualização: {{ now()->format('d/m/Y') }}</p>

    <div class="mt-10 space-y-8 text-sm leading-relaxed text-ink-muted">
        <section>
            <h2 class="text-lg font-medium text-ink">1. Aceitação</h2>
            <p class="mt-3">
                Ao criar uma conta na {{ config('imobplus.name') }}, você declara ter lido e aceito estes Termos de Uso e a
                <a href="{{ route('legal.privacidade') }}" class="text-accent hover:underline">Política de Privacidade</a>.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">2. Serviço</h2>
            <p class="mt-3">
                A Plataforma oferece software de gestão imobiliária, incluindo CRM, cadastro de imóveis, site público por subdomínio,
                gestão de equipe e cobrança de assinatura. Funcionalidades podem variar conforme o plano contratado.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">3. Conta e responsabilidades</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Você é responsável pela veracidade dos dados informados no cadastro.</li>
                <li>Deve manter suas credenciais em sigilo e notificar acessos não autorizados.</li>
                <li>Como cliente B2B, sua imobiliária é controladora dos dados de leads e clientes inseridos no CRM.</li>
                <li>Deve tratar dados pessoais em conformidade com a LGPD e obter consentimento quando necessário.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">4. Trial e assinatura</h2>
            <p class="mt-3">
                O período de trial gratuito é de {{ config('imobplus.trial_days') }} dias, salvo alteração comunicada.
                Após o trial, o acesso pleno depende da contratação de plano via Stripe.
                Cancelamentos seguem as regras do portal de assinatura e da Stripe.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">5. Uso aceitável</h2>
            <p class="mt-3">É proibido utilizar a Plataforma para:</p>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Atividades ilegais ou que violem direitos de terceiros;</li>
                <li>Envio de spam ou coleta abusiva de dados;</li>
                <li>Tentativas de invasão, engenharia reversa ou sobrecarga dos sistemas;</li>
                <li>Compartilhamento de credenciais com pessoas não autorizadas.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">6. Propriedade intelectual</h2>
            <p class="mt-3">
                A Plataforma, sua marca, código e interface pertencem à {{ config('imobplus.name') }}.
                Os conteúdos inseridos pela imobiliária (imóveis, fotos, textos) permanecem de propriedade do cliente.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">7. Limitação de responsabilidade</h2>
            <p class="mt-3">
                O serviço é fornecido “como está”, dentro dos limites da legislação aplicável.
                Não nos responsabilizamos por indisponibilidades de terceiros (Stripe, hospedagem, internet) ou por uso indevido dos dados pela imobiliária enquanto controladora.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">8. Rescisão</h2>
            <p class="mt-3">
                Você pode encerrar sua conta a qualquer momento pelo painel (sujeito a confirmação e política de retenção).
                Podemos suspender contas que violem estes termos ou por inadimplência.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">9. Foro e contato</h2>
            <p class="mt-3">
                Fica eleito o foro da comarca de domicílio do consumidor, quando aplicável.
                Contato: <a href="mailto:{{ config('imobplus.privacy_email') }}" class="text-accent hover:underline">{{ config('imobplus.privacy_email') }}</a>
            </p>
        </section>
    </div>
</article>
@endsection
