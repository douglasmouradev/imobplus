<?php

use App\Actions\Imoveis\ServeImovelFoto;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ImobiliariaController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\PlanoController;
use App\Http\Controllers\Billing\SubscriptionController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\Onboarding\SignupController;
use App\Http\Controllers\Painel\ClienteController;
use App\Http\Controllers\Painel\DashboardController as PainelDashboardController;
use App\Http\Controllers\Painel\EquipeController;
use App\Http\Controllers\Painel\ImovelController;
use App\Http\Controllers\Painel\LeadController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\Site\PublicLeadController;
use App\Http\Controllers\Site\PublicSiteController;
use App\Models\Imovel;
use App\Models\ImovelFoto;
use App\Models\Plano;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('health');
Route::get('/robots.txt', [RobotsController::class, 'platform'])->name('robots');
Route::get('/sitemap.xml', [RobotsController::class, 'platformSitemap'])->name('sitemap.platform');

Route::get('/', function () {
    return view('marketing.home', [
        'planos' => Plano::query()->where('ativo', true)->orderBy('ordem')->get(),
    ]);
})->name('home');

Route::get('/api/docs', [\App\Http\Controllers\Api\OpenApiController::class, 'docs'])->name('api.docs');

Route::get('/termos', [LegalController::class, 'termos'])->name('legal.termos');
Route::get('/privacidade', [LegalController::class, 'privacidade'])->name('legal.privacidade');
Route::get('/cookies', [LegalController::class, 'cookies'])->name('legal.cookies');
Route::get('/dados-pessoais', [LegalController::class, 'titular'])->name('legal.titular');

Route::prefix('assistente')->name('assistente.')->group(function () {
    Route::get('historico', [\App\Http\Controllers\Painel\AiAssistantController::class, 'history'])->name('historico');
    Route::post('chat', [\App\Http\Controllers\Painel\AiAssistantController::class, 'chat'])
        ->middleware('throttle:ai-assistant')
        ->name('chat');
});

Route::middleware(['auth', 'verified', 'tenant', 'subscribed', 'tenant.2fa'])->group(function () {
    Route::post('assistente/descricao-imovel', [\App\Http\Controllers\Painel\AiAssistantController::class, 'imovelDescription'])
        ->middleware('throttle:ai-assistant')
        ->name('assistente.descricao-imovel');
    Route::post('assistente/imoveis/{imovel}/descricao', [\App\Http\Controllers\Painel\AiAssistantController::class, 'imovelDescriptionFromModel'])
        ->middleware('throttle:ai-assistant')
        ->name('assistente.imoveis.descricao');
    Route::post('assistente/leads/{lead}/sugestao', [\App\Http\Controllers\Painel\AiAssistantController::class, 'leadSuggestion'])
        ->middleware('throttle:ai-assistant')
        ->name('assistente.leads.sugestao');
});

Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [SignupController::class, 'create'])->name('onboarding.signup');
    Route::post('/cadastro', [SignupController::class, 'store'])
        ->middleware('throttle:signup')
        ->name('onboarding.signup.store');
});

Route::prefix('site/{subdominio}')
    ->middleware(['tenant.public', 'throttle:public-site'])
    ->name('site.')
    ->group(function () {
        Route::get('/', [PublicSiteController::class, 'home'])->name('home');
        Route::get('/imoveis', [PublicSiteController::class, 'imoveis'])->name('imoveis');
        Route::get('/imoveis/{imovel}', [PublicSiteController::class, 'imovel'])->name('imovel');
        Route::get('/imoveis/{imovel}/fotos/{foto}', function (Imovel $imovel, ImovelFoto $foto, ServeImovelFoto $action) {
            return $action->public($imovel, $foto, request());
        })->name('imovel.foto');
        Route::get('/contato', [PublicSiteController::class, 'contato'])->name('contato');
        Route::get('/logo', [PublicSiteController::class, 'logo'])->name('logo');
        Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');
        Route::get('/feed.xml', \App\Http\Controllers\Site\PortalFeedController::class)->name('feed');
        Route::get('/manifest.json', [\App\Http\Controllers\Site\PwaController::class, 'manifest'])->name('manifest');
        Route::get('/sw.js', [\App\Http\Controllers\Site\PwaController::class, 'serviceWorker'])->name('sw');
        Route::get('/mapa/dados.json', \App\Http\Controllers\Site\MapDataController::class)->name('map.data');
        Route::get('/comparar', [\App\Http\Controllers\Site\CompareController::class, 'index'])->name('compare');
        Route::get('/sobre', [PublicSiteController::class, 'sobre'])->name('sobre');
        Route::get('/robots.txt', [PublicSiteController::class, 'robots'])->name('robots');
        Route::post('/contato', [PublicLeadController::class, 'store'])
            ->middleware('throttle:contact')
            ->name('contato.store');
    });

Route::middleware(['auth', 'verified', 'tenant'])->prefix('assinatura')->name('billing.')->group(function () {
    Route::get('/', [SubscriptionController::class, 'index'])->name('index');
    Route::post('/checkout/{plano}', [SubscriptionController::class, 'checkout'])
        ->middleware('throttle:billing-checkout')
        ->name('checkout');
    Route::get('/sucesso', [SubscriptionController::class, 'success'])->name('success');
    Route::get('/portal', [SubscriptionController::class, 'portal'])->name('portal');
});

Route::post('webhooks/whatsapp/evolution', [\App\Http\Controllers\Webhooks\WhatsAppWebhookController::class, 'evolution'])
    ->middleware('throttle:60,1')
    ->name('webhooks.whatsapp.evolution');

Route::middleware(['auth', 'verified', 'tenant', 'subscribed', 'tenant.2fa'])->prefix('painel')->name('painel.')->group(function () {
    Route::get('/manifest.json', [\App\Http\Controllers\Painel\PainelPwaController::class, 'manifest'])->name('manifest');
    Route::get('/sw.js', [\App\Http\Controllers\Painel\PainelPwaController::class, 'serviceWorker'])->name('sw');
    Route::get('/', PainelDashboardController::class)->name('dashboard');
    Route::get('/busca', \App\Http\Controllers\Painel\SearchController::class)->name('search');
    Route::get('/leads/polling', \App\Http\Controllers\Painel\LeadPollingController::class)->name('leads.polling');
    Route::post('leads/{lead}/whatsapp', [\App\Http\Controllers\Painel\LeadWhatsAppController::class, 'send'])->name('leads.whatsapp');
    Route::get('push/vapid-public-key', [\App\Http\Controllers\Painel\PushSubscriptionController::class, 'publicKey'])->name('push.public-key');
    Route::post('push/subscribe', [\App\Http\Controllers\Painel\PushSubscriptionController::class, 'store'])->name('push.subscribe');
    Route::delete('push/subscribe', [\App\Http\Controllers\Painel\PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');
    Route::get('/relatorios', [\App\Http\Controllers\Painel\RelatorioController::class, 'index'])->name('relatorios.index');
    Route::get('/relatorios/exportar/leads', [\App\Http\Controllers\Painel\RelatorioController::class, 'exportLeads'])->name('relatorios.export.leads');
    Route::get('/relatorios/exportar/imoveis', [\App\Http\Controllers\Painel\RelatorioController::class, 'exportImoveis'])->name('relatorios.export.imoveis');
    Route::get('/relatorios/exportar/comissoes', [\App\Http\Controllers\Painel\RelatorioController::class, 'exportComissoes'])->name('relatorios.export.comissoes');
    Route::get('/atividade', [\App\Http\Controllers\Painel\AuditLogController::class, 'index'])->name('atividade.index');
    Route::get('/importacao', [\App\Http\Controllers\Painel\ImportacaoController::class, 'index'])->name('importacao.index');
    Route::post('/importacao', [\App\Http\Controllers\Painel\ImportacaoController::class, 'store'])->name('importacao.store');
    Route::resource('imoveis', ImovelController::class)->parameters(['imoveis' => 'imovel'])->except(['store', 'update']);
    Route::post('imoveis', [ImovelController::class, 'store'])->middleware('throttle:media-upload')->name('imoveis.store');
    Route::match(['put', 'patch'], 'imoveis/{imovel}', [ImovelController::class, 'update'])->middleware('throttle:media-upload')->name('imoveis.update');
    Route::get('imoveis/{imovel}/fotos/{foto}', [ImovelController::class, 'showFoto'])->name('imoveis.fotos.show');
    Route::delete('imoveis/{imovel}/fotos/{foto}', [ImovelController::class, 'destroyFoto'])->name('imoveis.fotos.destroy');
    Route::patch('imoveis/{imovel}/fotos/{foto}/capa', [ImovelController::class, 'setCapa'])->name('imoveis.fotos.capa');
    Route::resource('clientes', ClienteController::class)->parameters(['clientes' => 'cliente']);
    Route::get('leads/kanban/coluna', [LeadController::class, 'kanbanColumn'])->name('leads.kanban.column');
    Route::resource('leads', LeadController::class)->parameters(['leads' => 'lead']);
    Route::patch('leads/{lead}/estagio', [LeadController::class, 'updateEstagio'])->name('leads.estagio');
    Route::post('leads/{lead}/converter-cliente', [LeadController::class, 'convertToCliente'])->name('leads.convert');
    Route::post('leads/{lead}/interacoes', [LeadController::class, 'storeInteracao'])->name('leads.interacoes.store');
    Route::get('perfil', [\App\Http\Controllers\Painel\ProfileController::class, 'show'])->name('perfil');
    Route::put('perfil/notificacoes', [\App\Http\Controllers\Painel\ProfileController::class, 'updateNotifications'])->name('perfil.notificacoes');
    Route::get('perfil/2fa', [\App\Http\Controllers\Painel\ProfileController::class, 'twoFactor'])
        ->middleware('password.confirm')
        ->name('perfil.2fa');

    Route::middleware('plan.feature:api')->prefix('integracoes')->name('integracoes.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Painel\IntegracaoController::class, 'index'])->name('index');
        Route::post('/tokens', [\App\Http\Controllers\Painel\IntegracaoController::class, 'storeToken'])->name('tokens.store');
        Route::delete('/tokens/{tokenId}', [\App\Http\Controllers\Painel\IntegracaoController::class, 'destroyToken'])->name('tokens.destroy');
        Route::get('/webhooks', [\App\Http\Controllers\Painel\WebhookController::class, 'index'])->name('webhooks.index');
        Route::get('/webhooks/criar', [\App\Http\Controllers\Painel\WebhookController::class, 'create'])->name('webhooks.create');
        Route::post('/webhooks', [\App\Http\Controllers\Painel\WebhookController::class, 'store'])->name('webhooks.store');
        Route::get('/webhooks/{webhook}', [\App\Http\Controllers\Painel\WebhookController::class, 'show'])->name('webhooks.show');
        Route::delete('/webhooks/{webhook}', [\App\Http\Controllers\Painel\WebhookController::class, 'destroy'])->name('webhooks.destroy');
    });
    Route::get('portais', [\App\Http\Controllers\Painel\PortalFeedController::class, 'index'])->name('portais.index');
    Route::post('portais/sincronizar', [\App\Http\Controllers\Painel\PortalFeedController::class, 'sync'])->name('portais.sync');
    Route::get('automacao', [\App\Http\Controllers\Painel\LeadAutomationController::class, 'index'])->name('automacao.index');
    Route::patch('automacao/{rule}/toggle', [\App\Http\Controllers\Painel\LeadAutomationController::class, 'toggle'])->name('automacao.toggle');
    Route::post('buscas-salvas', [\App\Http\Controllers\Painel\SavedSearchController::class, 'store'])->name('buscas.store');
    Route::delete('buscas-salvas/{savedSearch}', [\App\Http\Controllers\Painel\SavedSearchController::class, 'destroy'])->name('buscas.destroy');
    Route::get('privacidade/exportar', [\App\Http\Controllers\Painel\DataPrivacyController::class, 'export'])
        ->middleware(['password.confirm', 'throttle:privacy-export'])
        ->name('privacidade.export');
    Route::get('privacidade/exportar-organizacao', [\App\Http\Controllers\Painel\DataPrivacyController::class, 'exportOrganizacao'])
        ->middleware(['password.confirm', 'throttle:privacy-export'])
        ->name('privacidade.export-organizacao');
    Route::delete('privacidade/conta', [\App\Http\Controllers\Painel\DataPrivacyController::class, 'destroy'])
        ->middleware('throttle:privacy-delete')
        ->name('privacidade.destroy');
    Route::post('leads/{lead}/anonimizar', [LeadController::class, 'anonymize'])->name('leads.anonymize');
    Route::post('clientes/{cliente}/anonimizar', [ClienteController::class, 'anonymize'])->name('clientes.anonymize');
    Route::get('configuracoes', [\App\Http\Controllers\Painel\ConfiguracaoController::class, 'edit'])->name('configuracoes.edit');
    Route::put('configuracoes', [\App\Http\Controllers\Painel\ConfiguracaoController::class, 'update'])->name('configuracoes.update');
    Route::post('configuracoes/verificar-dominio', [\App\Http\Controllers\Painel\ConfiguracaoController::class, 'verifyDominio'])->name('configuracoes.verify-domain');
    Route::get('configuracoes/logo', [\App\Http\Controllers\Painel\ConfiguracaoController::class, 'logo'])->name('configuracoes.logo');
    Route::middleware('plan.feature:agenda')->group(function () {
        Route::get('visitas', [\App\Http\Controllers\Painel\VisitaController::class, 'index'])->name('visitas.index');
        Route::get('visitas/criar', [\App\Http\Controllers\Painel\VisitaController::class, 'create'])->name('visitas.create');
        Route::post('visitas', [\App\Http\Controllers\Painel\VisitaController::class, 'store'])->name('visitas.store');
        Route::get('visitas/{visita}', [\App\Http\Controllers\Painel\VisitaController::class, 'show'])->name('visitas.show');
        Route::get('visitas/{visita}/ics', [\App\Http\Controllers\Painel\VisitaController::class, 'ics'])->name('visitas.ics');
        Route::patch('visitas/{visita}/status', [\App\Http\Controllers\Painel\VisitaController::class, 'updateStatus'])->name('visitas.status');
        Route::delete('visitas/{visita}', [\App\Http\Controllers\Painel\VisitaController::class, 'destroy'])->name('visitas.destroy');
    });
    Route::middleware('plan.feature:propostas')->group(function () {
        Route::get('propostas', [\App\Http\Controllers\Painel\PropostaController::class, 'index'])->name('propostas.index');
        Route::get('propostas/criar', [\App\Http\Controllers\Painel\PropostaController::class, 'create'])->name('propostas.create');
        Route::post('propostas', [\App\Http\Controllers\Painel\PropostaController::class, 'store'])->name('propostas.store');
        Route::get('propostas/{proposta}', [\App\Http\Controllers\Painel\PropostaController::class, 'show'])->name('propostas.show');
        Route::get('propostas/{proposta}/pdf', [\App\Http\Controllers\Painel\PropostaController::class, 'pdf'])->name('propostas.pdf');
        Route::patch('propostas/{proposta}/status', [\App\Http\Controllers\Painel\PropostaController::class, 'updateStatus'])->name('propostas.status');
        Route::delete('propostas/{proposta}', [\App\Http\Controllers\Painel\PropostaController::class, 'destroy'])->name('propostas.destroy');
        Route::get('contratos', [\App\Http\Controllers\Painel\ContratoController::class, 'index'])->name('contratos.index');
        Route::get('contratos/criar', [\App\Http\Controllers\Painel\ContratoController::class, 'create'])->name('contratos.create');
        Route::post('contratos', [\App\Http\Controllers\Painel\ContratoController::class, 'store'])->name('contratos.store');
        Route::get('contratos/{contrato}', [\App\Http\Controllers\Painel\ContratoController::class, 'show'])->name('contratos.show');
        Route::get('contratos/{contrato}/pdf', [\App\Http\Controllers\Painel\ContratoController::class, 'pdf'])->name('contratos.pdf');
        Route::patch('contratos/{contrato}/status', [\App\Http\Controllers\Painel\ContratoController::class, 'updateStatus'])->name('contratos.status');
        Route::post('contratos/{contrato}/comissao', [\App\Http\Controllers\Painel\ContratoController::class, 'gerarComissao'])->name('contratos.comissao');
        Route::delete('contratos/{contrato}', [\App\Http\Controllers\Painel\ContratoController::class, 'destroy'])->name('contratos.destroy');
    });
    Route::middleware('plan.feature:financeiro')->group(function () {
        Route::get('comissoes', [\App\Http\Controllers\Painel\ComissaoController::class, 'index'])->name('comissoes.index');
        Route::get('comissoes/criar', [\App\Http\Controllers\Painel\ComissaoController::class, 'create'])->name('comissoes.create');
        Route::post('comissoes', [\App\Http\Controllers\Painel\ComissaoController::class, 'store'])->name('comissoes.store');
        Route::patch('comissoes/{comissao}/pagar', [\App\Http\Controllers\Painel\ComissaoController::class, 'marcarPago'])->name('comissoes.pagar');
        Route::delete('comissoes/{comissao}', [\App\Http\Controllers\Painel\ComissaoController::class, 'destroy'])->name('comissoes.destroy');
    });
    Route::get('equipe', [EquipeController::class, 'index'])->name('equipe.index');
    Route::get('equipe/criar', [EquipeController::class, 'create'])->name('equipe.create');
    Route::post('equipe', [EquipeController::class, 'store'])->name('equipe.store');
    Route::delete('equipe/{membro}', [EquipeController::class, 'destroy'])->name('equipe.destroy');
    Route::patch('equipe/{membro}/papel', [EquipeController::class, 'updateRole'])->name('equipe.role');
});

Route::middleware(['auth', 'super_admin', 'super_admin.2fa'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/imobiliarias', [ImobiliariaController::class, 'index'])->name('imobiliarias.index');
    Route::get('/imobiliarias/{imobiliaria}', [ImobiliariaController::class, 'show'])->name('imobiliarias.show');
    Route::patch('/imobiliarias/{imobiliaria}/toggle', [ImobiliariaController::class, 'toggleStatus'])->name('imobiliarias.toggle');
    Route::post('/imobiliarias/{imobiliaria}/impersonate', [ImpersonationController::class, 'start'])
        ->middleware('password.confirm')
        ->name('imobiliarias.impersonate');
    Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');
});

Route::post('/admin/impersonate/stop', [ImpersonationController::class, 'stop'])
    ->middleware(['auth', 'impersonating'])
    ->name('admin.impersonate.stop');
