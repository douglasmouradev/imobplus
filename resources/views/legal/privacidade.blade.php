@extends('layouts.legal')

@section('title', 'Política de Privacidade — '.config('imobplus.name'))

@section('content')
<article class="prose-legal">
    <h1 class="text-3xl sm:text-4xl">Política de Privacidade</h1>
    <p class="mt-2 text-sm text-ink-muted">Versão {{ config('imobplus.legal_version') }} · Última atualização: {{ now()->format('d/m/Y') }}</p>

    <div class="mt-10 space-y-8 text-sm leading-relaxed text-ink-muted">
        <section>
            <h2 class="text-lg font-medium text-ink">1. Quem somos</h2>
            <p class="mt-3">
                A {{ config('imobplus.name') }} (“Plataforma”) é um serviço SaaS de gestão imobiliária.
                Para fins da Lei nº 13.709/2018 (LGPD), atuamos como <strong class="text-ink">controlador</strong> dos dados dos usuários cadastrados na plataforma e das imobiliárias clientes,
                e como <strong class="text-ink">operador</strong> dos dados pessoais tratados pelas imobiliárias em seus CRMs e sites públicos.
            </p>
            <p class="mt-3">
                Encarregado de dados: {{ config('imobplus.dpo_name') }} —
                <a href="mailto:{{ config('imobplus.privacy_email') }}" class="text-accent hover:underline">{{ config('imobplus.privacy_email') }}</a>
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">2. Dados que coletamos</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li><strong class="text-ink">Cadastro na plataforma:</strong> nome, e-mail, telefone, senha (armazenada com hash), subdomínio e dados da imobiliária.</li>
                <li><strong class="text-ink">Uso do painel:</strong> registros de acesso (IP, sessão, logs operacionais).</li>
                <li><strong class="text-ink">CRM e site público (por imobiliária):</strong> leads e clientes (nome, e-mail, telefone, CPF/CNPJ, endereço, mensagens).</li>
                <li><strong class="text-ink">Pagamentos:</strong> dados de cobrança processados pela Stripe; armazenamos identificadores de cliente e últimos dígitos do cartão.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">3. Finalidades e bases legais</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Prestação do serviço contratado (execução de contrato — art. 7º, V).</li>
                <li>Criação de conta e autenticação (execução de contrato).</li>
                <li>Atendimento a leads enviados pelo site da imobiliária (consentimento do titular — art. 7º, I).</li>
                <li>Segurança, prevenção a fraudes e cumprimento legal (legítimo interesse e obrigação legal).</li>
                <li>Comunicações sobre o serviço (execução de contrato).</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">4. Compartilhamento e subprocessadores</h2>
            <p class="mt-3">Podemos compartilhar dados com prestadores essenciais à operação:</p>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li><strong class="text-ink">Stripe</strong> — processamento de pagamentos.</li>
                <li><strong class="text-ink">Provedor de hospedagem e e-mail</strong> — infraestrutura e notificações.</li>
                <li><strong class="text-ink">Google Fonts</strong> — carregamento de tipografia (pode envolver IP do visitante).</li>
            </ul>
            <p class="mt-3">Não vendemos dados pessoais.</p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">5. Retenção</h2>
            <p class="mt-3">
                Mantemos os dados enquanto a conta estiver ativa ou conforme necessário para cumprir obrigações legais.
                Leads e clientes excluídos ou anonimizados permanecem apenas com dados mínimos para histórico operacional, quando aplicável.
                Backups seguem o mesmo prazo de retenção da infraestrutura contratada.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">6. Seus direitos (LGPD)</h2>
            <p class="mt-3">Você pode solicitar:</p>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Confirmação e acesso aos dados;</li>
                <li>Correção de dados incompletos ou desatualizados;</li>
                <li>Anonimização, bloqueio ou eliminação;</li>
                <li>Portabilidade;</li>
                <li>Revogação do consentimento;</li>
                <li>Informação sobre compartilhamentos.</li>
            </ul>
            <p class="mt-3">
                Usuários da plataforma podem exportar dados e solicitar exclusão da conta em
                <strong class="text-ink">Painel → Meu perfil → Privacidade</strong>.
                Visitantes do site de uma imobiliária devem contatar a imobiliária controladora ou
                <a href="{{ route('legal.titular') }}" class="text-accent hover:underline">nosso canal do titular</a>.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">7. Segurança</h2>
            <p class="mt-3">
                Adotamos isolamento multi-tenant, criptografia de senhas, autenticação em dois fatores opcional,
                limites de requisição e controle de acesso por papéis. Em produção, recomendamos sessões criptografadas e HTTPS.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">8. Alterações</h2>
            <p class="mt-3">
                Esta política pode ser atualizada. A versão vigente será indicada no topo desta página.
                Mudanças relevantes serão comunicadas por e-mail ou aviso na plataforma.
            </p>
        </section>

        <section>
            <h2 class="text-lg font-medium text-ink">9. Contato</h2>
            <p class="mt-3">
                Dúvidas sobre privacidade:
                <a href="mailto:{{ config('imobplus.privacy_email') }}" class="text-accent hover:underline">{{ config('imobplus.privacy_email') }}</a>
            </p>
        </section>
    </div>
</article>
@endsection
