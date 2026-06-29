# Imob+

SaaS multi-tenant para imobiliárias — gestão de imóveis, clientes, leads, equipe e assinatura via Stripe.

## Requisitos

- PHP 8.4+
- Composer
- Node.js 20+
- MySQL 8+
- Redis (recomendado em produção)

## Setup local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Acesse: http://localhost:8000

### Docker (app + MySQL + Redis + worker + scheduler)

```bash
docker compose up -d
docker compose exec app php artisan migrate --seed
```

Horizon (monitoramento de filas): `docker compose --profile horizon up -d horizon`

### Site público da imobiliária (local)

http://localhost:8000/site/alpha-imoveis

### Credenciais de teste

`php artisan db:seed --class=LocalTestSeeder`

| Perfil | Subdomínio | E-mail | Senha |
|--------|------------|--------|-------|
| Super admin | *(em branco)* | admin@imobplus.local | password |
| Dono | alpha-imoveis | marina@alpha-imoveis.local | password |
| Gerente | alpha-imoveis | ricardo@alpha-imoveis.local | password |
| Corretor | alpha-imoveis | juliana@alpha-imoveis.local | password |

## Módulos

| Rota | Descrição |
|------|-----------|
| `/painel` | Dashboard, imóveis, clientes, leads (kanban), relatórios, atividade, importação CSV, visitas, propostas, contratos, comissões, equipe, integrações |
| `/assinatura` | Planos e billing Stripe |
| `/site/{subdominio}` | Site público, comparador, PWA, feed XML portais, página Sobre |
| `/admin` | Super admin da plataforma (2FA obrigatório) |
| `/api/v1` | API REST imóveis/leads/clientes/visitas (Enterprise) + [docs](/api/docs) |
| `/health` | Health check (DB, cache, queue, storage) |
| `/horizon` | Dashboard de filas (super admin + 2FA) |

## Comandos agendados (scheduler)

| Comando | Descrição |
|---------|-----------|
| `imob:backup` | Backup SQL diário |
| `imob:verify-domains` | Verifica DNS de domínios customizados |
| `imob:send-trial-reminders` | E-mail trial D-3 e D-1 |
| `imob:send-visita-reminders` | Lembretes de visitas |
| `imob:send-weekly-summaries` | Resumo semanal para donos/gerentes |
| `imob:alert-stale-leads` | Alerta leads sem contato (SLA) |
| `imob:prune-inactive-leads` | Anonimização LGPD de leads perdidos |

## E-mails transacionais

Boas-vindas (signup), convite de equipe, novo lead, falha de pagamento, trial expirando, lembrete de visita, resumo semanal e alerta de lead parado.

### Backup

O comando `imob:backup` tenta nesta ordem: **mysqldump** → **Docker** (`docker compose exec mysql`) → **export PHP**.

No Windows, se `mysqldump` não estiver no PATH:

```env
IMOBPLUS_MYSQLDUMP_PATH="C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqldump.exe"
```

Ou suba o MySQL do projeto: `docker compose up -d mysql` (usa backup via Docker automaticamente).

Cada imobiliária expõe `GET /site/{subdominio}/feed.xml` (formato VRSync) para integração com ZAP, Viva Real e similares.

## Produção

Copie `.env.production.example` para `.env` e configure:

- `QUEUE_CONNECTION=redis` + worker (`php artisan queue:work`) ou Horizon (`php artisan horizon`)
- `CACHE_STORE=redis` + `SESSION_DRIVER=redis`
- `IMOBPLUS_MEDIA_DISK=s3` + CDN
- `SESSION_DOMAIN=.seudominio.com`
- `SENTRY_LARAVEL_DSN` para erros em produção
- Scheduler: `php artisan schedule:work` ou cron

PDFs e fotos são processados em fila (`GeneratePropostaPdfJob`, `ProcessImovelFotoJob`).

## Testes

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

CI executa testes, Pint e build do frontend.

## Variáveis

| Variável | Descrição |
|----------|-----------|
| `IMOBPLUS_ENFORCE_SUBSCRIPTION` | Bloqueia painel sem assinatura/trial |
| `IMOBPLUS_MEDIA_DISK` | Disco para fotos/PDFs (`local` ou `s3`) |
| `IMOBPLUS_PROCESS_MEDIA_SYNC` | Processa fotos na request (dev/teste) |
| `IMOBPLUS_TENANT_CACHE_TTL` | Cache de lookup de subdomínio (segundos) |
| `IMOBPLUS_DASHBOARD_CACHE_TTL` | Cache do dashboard por tenant (segundos) |
| `REDIS_*` | Fila, cache e sessão em produção |
| `AWS_*` | S3 quando `IMOBPLUS_MEDIA_DISK=s3` |
| `SENTRY_LARAVEL_DSN` | Monitoramento de erros (Sentry) |
| `SENTRY_TRACES_SAMPLE_RATE` | Amostragem de traces (0.0–1.0) |
| `IMOBPLUS_CDN_URL` | CDN para imagens (CSP e assets) |
| `HORIZON_MAIL` | E-mail para alertas de fila (Horizon) |
| `STRIPE_KEY` / `STRIPE_SECRET` | Chaves da API Stripe (modo test em dev) |
| `STRIPE_PRICE_*` | Price IDs dos planos (ver abaixo) |
| `IMOBPLUS_ANALYTICS_ID` | Domínio Plausible (analytics) |
| `IMOBPLUS_API_TOKEN_TTL_DAYS` | Expiração padrão de tokens API |
| `IMOBPLUS_REQUIRE_DOMAIN_VERIFICATION` | Exige DNS verificado para domínio custom |
| `IMOBPLUS_LEAD_SLA_HOURS` | Horas para alerta de lead parado |

### Stripe (checkout de planos)

1. Crie produtos/preços em [Stripe Dashboard (test)](https://dashboard.stripe.com/test/products) — um preço recorrente mensal por plano.
2. No `.env`:

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_PRICE_STARTER=price_...
STRIPE_PRICE_PROFISSIONAL=price_...
STRIPE_PRICE_ENTERPRISE=price_...
```

3. Sincronize com o banco:

```bash
php artisan imob:sync-stripe-prices
```

Sem isso, o **trial de 14 dias** continua funcionando; apenas o botão “Assinar” no checkout fica indisponível.
