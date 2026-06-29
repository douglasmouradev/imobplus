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
| `/painel` | Dashboard (cache + onboarding), imóveis, clientes, leads (kanban paginado), visitas, propostas, contratos, comissões, equipe, integrações (Enterprise) |
| `/assinatura` | Planos e billing Stripe |
| `/site/{subdominio}` | Site público (+ domínio customizado Enterprise) |
| `/admin` | Super admin da plataforma (2FA obrigatório) |
| `/api/v1` | API REST read/write (plano Enterprise, Sanctum) + [docs](/api/docs) |
| `/health` | Health check (DB, cache, queue, storage) |
| `/horizon` | Dashboard de filas (super admin + 2FA) |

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
