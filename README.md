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
| `/painel` | Dashboard, imóveis, clientes, leads (kanban), relatórios, atividade, importação CSV, visitas, propostas, contratos, comissões, equipe, integrações, **assistente de IA** |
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

Backups remotos (S3), rotação e alertas:

```env
IMOBPLUS_BACKUP_DISK=s3
IMOBPLUS_BACKUP_KEEP_DAYS=7
IMOBPLUS_BACKUP_ALERT_EMAIL=ops@seudominio.com
```

Comandos: `php artisan imob:backup` (diário 03:00) e `php artisan imob:prune-backups` (03:30).

Cada imobiliária expõe `GET /site/{subdominio}/feed.xml` (formato VRSync) para integração com ZAP, Viva Real e similares. Validação e logs em **Painel → Portais**.

### Sprint G/H/I (recursos recentes)

- **Portais**: validação do feed XML + histórico de acessos
- **Mapa no site**: imóveis com latitude/longitude em `/site/{sub}/imoveis`
- **PWA**: manifest + service worker (`/sw.js`)
- **Visitas**: exportação `.ics` para calendário
- **Notificações**: preferências por usuário no perfil
- **Onboarding**: tour guiado no dashboard
- **Admin**: funil de ativação (cadastro → imóvel → lead → assinatura)
- **PDFs**: views customizáveis via `IMOBPLUS_PDF_VIEW_PROPOSTA` / `CONTRATO`
- **CI**: PHPStan (Larastan) + Playwright E2E
- **Deploy**: workflow SSH com secrets `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_KEY`, `DEPLOY_PATH`
- **Assistente de IA** (OpenAI): chat flutuante em **todas as páginas**, descrição de imóveis, análise de leads — **todos os planos**

### Sprint J — alto impacto (WhatsApp, ZAP, Push)

- **WhatsApp**: envio na ficha do lead + botão **Enviar WhatsApp** após análise IA
- **Evolution API**: `IMOBPLUS_WHATSAPP_DRIVER=evolution` + webhook de mensagens recebidas
- **ZAP Imóveis**: push via API (`POST /listings`) quando chave configurada
- **Push PWA**: notificações de novo lead (`php artisan imob:generate-vapid-keys`)

- **Geocodificação**: latitude/longitude automáticas ao salvar imóvel (BrasilAPI + Nominatim)
- **Portais**: sincronização ZAP/Viva Real/OLX com status por imóvel + botão sincronizar
- **Automação de leads**: regras (round-robin, alertas, WhatsApp) em **Painel → Automação**
- **WhatsApp API**: driver Evolution API configurável no `.env`
- **Busca avançada**: filtros extras em imóveis + buscas salvas
- **Funil de vendas**: métricas lead → visita → proposta → contrato em Relatórios
- **PWA do painel**: instalável via `/painel/manifest.json`
- **Kanban em tempo quase real**: polling atualiza cards movidos por outros usuários
- **Mapa**: botão "Perto de mim" no site público
- **Admin**: score de saúde por tenant
- **IA**: contexto com dados reais do tenant + logs de uso + retenção configurável

### Assistente de IA

Disponível em **todas as páginas** e **todos os planos** (visitantes, painel, site, admin). Configure no `.env`:

```env
IMOBPLUS_AI_ENABLED=true
IMOBPLUS_AI_MOCK_IN_LOCAL=true
IMOBPLUS_OPENAI_API_KEY=sk-...
IMOBPLUS_AI_MODEL=gpt-4o-mini
```

Sem chave OpenAI, em **local** o assistente funciona em **modo demonstração** com respostas pré-definidas. Com a chave, usa GPT.

- Botão flutuante no canto inferior direito (qualquer página)
- **Gerar descrição com IA** no formulário de imóveis
- **Analisar lead com IA** na ficha do lead (score + mensagem sugerida)

Comandos agendados adicionais:

| Comando | Descrição |
|---------|-----------|
| `imob:sync-portals` | Sincroniza imóveis com portais (04:00) |
| `imob:run-lead-automations` | Regras para leads parados |
| `imob:prune-ai-logs` | Remove logs antigos da IA |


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
vendor/bin/phpstan analyse
npm run build
npm run test:e2e
```

CI executa testes, Pint, PHPStan, build do frontend e Playwright.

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
| `IMOBPLUS_BACKUP_DISK` | Disco remoto para backups (`s3`, etc.) |
| `IMOBPLUS_BACKUP_KEEP_DAYS` | Dias para manter backups locais |
| `IMOBPLUS_BACKUP_ALERT_EMAIL` | E-mail de alerta se backup falhar |
| `IMOBPLUS_PDF_VIEW_PROPOSTA` | View Blade do PDF de proposta |
| `IMOBPLUS_PDF_VIEW_CONTRATO` | View Blade do PDF de contrato |
| `IMOBPLUS_AI_ENABLED` | Ativa assistente de IA |
| `IMOBPLUS_AI_MOCK_IN_LOCAL` | Modo demo sem OpenAI (só local) |
| `IMOBPLUS_OPENAI_API_KEY` | Chave API OpenAI |
| `IMOBPLUS_AI_MODEL` | Modelo (padrão: gpt-4o-mini) |
| `IMOBPLUS_AI_DAILY_LIMIT` | Limite diário de requisições por imobiliária |
| `IMOBPLUS_AI_RETENTION_DAYS` | Dias para manter logs da IA |
| `IMOBPLUS_GEOCODING_ENABLED` | Geocodificar imóveis automaticamente |
| `IMOBPLUS_WHATSAPP_DRIVER` | `link` ou `evolution` |
| `IMOBPLUS_PORTAL_SYNC_ENABLED` | Ativa sync com portais |
| `IMOBPLUS_PORTAL_DRIVERS` | Portais: zap,vivareal,olx |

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
