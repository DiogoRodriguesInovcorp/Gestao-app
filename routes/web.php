<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\PropostaController;
use App\Http\Controllers\ArtigoController;
use App\Http\Controllers\EncomendaController;
use App\Http\Controllers\FaturaFornecedorController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ArquivoDocumentoController;
use App\Http\Controllers\UtilizadorController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissaoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LogController;
use App\Http\Controllers\EncomendaFornecedorController;
use App\Http\Controllers\ContaBancariaController;
use App\Http\Controllers\ContaCorrenteClienteController;
use App\Http\Controllers\ContaCorrenteFornecedorController;
use Inertia\Inertia;
use App\Http\Controllers\OrdemTrabalhoController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\DealActivityController;
use App\Http\Controllers\DealLineController;
use App\Http\Controllers\DealProductStatsController;
use App\Http\Controllers\DealAutomationController;
use App\Http\Controllers\LeadFormController;
use App\Http\Controllers\PublicLeadFormController;
use App\Http\Controllers\CrmChatController;
use App\Http\Controllers\CrmDashboardController;
use App\Http\Controllers\AiSuggestionController;

Route::middleware(['auth'])->group(function () {
    Route::resource('clientes', ClienteController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('fornecedores', FornecedorController::class);
    Route::resource('contactos', ContactoController::class);
    Route::post('/propostas/{proposta}/converter', [PropostaController::class, 'converter'])->name('propostas.converter');
    Route::get('/propostas/{proposta}/pdf', [PropostaController::class, 'pdf'])->name('propostas.pdf');
    Route::resource('propostas', PropostaController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('artigos', ArtigoController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('encomendas', EncomendaController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('faturas-fornecedor', FaturaFornecedorController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::get('/calendario', [EventoController::class, 'index'])->name('calendario.index');
    Route::post('/calendario/eventos', [EventoController::class, 'store'])->name('calendario.eventos.store');
    Route::resource('arquivo', ArquivoDocumentoController::class)->only(['index', 'store']);
    Route::get('/arquivo/{documento}/download', [ArquivoDocumentoController::class, 'download'])->name('arquivo.download');
    Route::delete('/arquivo/{documento}', [ArquivoDocumentoController::class, 'destroy'])->name('arquivo.destroy');
    Route::resource('utilizadores', UtilizadorController::class);
    Route::get('/configuracoes', [ConfiguracaoController::class, 'index']);
    Route::get('/configuracoes/empresa', [ConfiguracaoController::class, 'empresa']);
    Route::post('/configuracoes/empresa', [ConfiguracaoController::class, 'guardarEmpresa']);
    Route::get('/configuracoes/paises', [ConfiguracaoController::class, 'paises']);
    Route::post('/configuracoes/paises', [ConfiguracaoController::class, 'storePais']);
    Route::get('/configuracoes/iva', [ConfiguracaoController::class, 'iva']);
    Route::post('/configuracoes/iva', [ConfiguracaoController::class, 'storeIva']);
    Route::resource('contas-bancarias', ContaBancariaController::class);

    Route::resource('permissoes', PermissaoController::class)->middleware(['auth', 'permission:permissoes.read']);

    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');

    })->middleware('auth')->name('logout');

    Route::get('/encomendas-fornecedor', [EncomendaFornecedorController::class, 'index'])
    ->name('encomendas-fornecedor.index');

    Route::delete('/encomendas-fornecedor/{encomendaFornecedor}', [EncomendaFornecedorController::class, 'destroy'])
        ->name('encomendas-fornecedor.destroy');

    Route::post('/encomendas/{encomenda}/converter-fornecedores', [EncomendaController::class, 'converterFornecedores'])
        ->name('encomendas.converter-fornecedores');

    Route::get('/encomendas/{encomenda}/pdf', [EncomendaController::class, 'pdf'])
    ->name('encomendas.pdf');

    Route::get('/conta-corrente-clientes', [ContaCorrenteClienteController::class, 'index'])
    ->middleware(['auth', 'permission:faturas_fornecedor.read'])
    ->name('conta-corrente-clientes.index');

    Route::get('/conta-corrente-fornecedores', [ContaCorrenteFornecedorController::class, 'index'])
    ->middleware(['auth', 'permission:faturas_fornecedor.read'])
    ->name('conta-corrente-fornecedores.index');

    Route::get('/logs', [LogController::class, 'index'])
    ->middleware('permission:logs.read')
    ->name('logs.index');

    Route::get('/gestao', fn () => Inertia::render('Gestao/Index'))
        ->middleware(['auth'])
        ->name('gestao.index');

    Route::get('/comercial', fn () => Inertia::render('Comercial/Index'))
        ->middleware(['auth'])
        ->name('comercial.index');

    Route::get('/financeiro', fn () => Inertia::render('Financeiro/Index'))
        ->middleware(['auth'])
        ->name('financeiro.index');

    Route::get('/outros', fn () => Inertia::render('Outros/Index'))
        ->middleware(['auth'])
        ->name('outros.index');

    Route::get('/acessos', fn () => Inertia::render('Acessos/Index'))
        ->middleware(['auth', 'permission:permissoes.read|utilizadores.read'])
        ->name('acessos.index');

    Route::resource('ordens-trabalho', OrdemTrabalhoController::class)
    ->middleware([
        'auth',
        'permission:ordens_trabalho.read|ordens_trabalho.create|ordens_trabalho.update|ordens_trabalho.delete'
    ]);

    Route::get('/tenants', [TenantController::class, 'index'])
    ->name('tenants.index');

    Route::get('/tenants/create', [TenantController::class, 'create'])
        ->name('tenants.create');

    Route::post('/tenants', [TenantController::class, 'store'])
        ->name('tenants.store');

    Route::post('/tenants/{tenant}/switch', [TenantController::class, 'switch'])
        ->name('tenants.switch');

    Route::get('/tenant/settings', [TenantController::class, 'settings'])
        ->middleware(['auth'])
        ->name('tenant.settings');

    Route::post('/tenant/settings', [TenantController::class, 'updateSettings'])
        ->middleware(['auth'])
        ->name('tenant.settings.update');

    Route::get('/onboarding', [TenantController::class, 'onboarding'])
        ->middleware(['auth'])
        ->name('tenant.onboarding');

    Route::post('/onboarding/complete', [TenantController::class, 'completeOnboarding'])
        ->middleware(['auth'])
        ->name('tenant.onboarding.complete');

    Route::get('/billing', [BillingController::class, 'index'])
        ->name('billing.index');

    Route::post('/billing/change-plan', [BillingController::class, 'changePlan'])
        ->name('billing.change-plan');

    Route::post('/billing/cancel', [BillingController::class, 'cancel'])
        ->name('billing.cancel');

    Route::post('/billing/resume', [BillingController::class, 'resume'])
        ->name('billing.resume');

    Route::get('/advanced-reports', function () {
        })->middleware([
            'auth',
            'feature:premium_reports'
    ]);

    Route::middleware(['auth', 'trial'])->group(function () {

        Route::resource('clientes', ClienteController::class)
            ->middleware('trial');

        Route::resource('fornecedores', FornecedorController::class)
            ->middleware('trial');

        Route::resource('propostas', PropostaController::class)
            ->middleware('trial');

        Route::resource('encomendas', EncomendaController::class)
            ->middleware('trial');
    });

    Route::resource('people', PersonController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::resource('deals', DealController::class)
        ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);

    Route::post('/deals/{deal}/activities', [DealActivityController::class, 'store'])
        ->name('deals.activities.store');

    Route::post('/deals/{deal}/proposal', [DealController::class, 'uploadProposal'])
        ->name('deals.proposal.upload');

    Route::post('/deals/{deal}/send-proposal', [DealController::class, 'sendProposal'])
        ->name('deals.proposal.send');

    Route::post('/deals/{deal}/cancel-follow-up', [DealController::class, 'cancelFollowUp'])
        ->name('deals.cancel-follow-up');

    Route::post('/deals/{deal}/lines', [DealLineController::class, 'store'])
        ->name('deals.lines.store');

    Route::delete('/deals/{deal}/lines/{line}', [DealLineController::class, 'destroy'])
        ->name('deals.lines.destroy');

    Route::get('/deals-product-stats', [DealProductStatsController::class, 'index'])
        ->name('deals.product-stats');

    Route::get('/deals-product-stats/{artigo}', [DealProductStatsController::class, 'show'])
        ->name('deals.product-stats.show');

    Route::resource('deal-automations', DealAutomationController::class)
        ->only(['index', 'store', 'destroy']);

    Route::resource('lead-forms', LeadFormController::class)
        ->only(['index', 'store', 'destroy']);

    Route::get('/lead/{slug}', [PublicLeadFormController::class, 'show']);
    Route::post('/lead/{slug}', [PublicLeadFormController::class, 'submit']);

    Route::get('/lead-forms/{leadForm}/submissions', [LeadFormController::class, 'submissions'])
        ->name('lead-forms.submissions');

    Route::get('/crm-chat', [CrmChatController::class, 'index'])
        ->name('crm-chat.index');

    Route::post('/crm-chat/ask', [CrmChatController::class, 'ask'])
        ->name('crm-chat.ask');

    Route::get('/crm-dashboard', [CrmDashboardController::class, 'index']);

    Route::get('/ai-suggestions', [AiSuggestionController::class, 'index'])
        ->name('ai-suggestions.index');

    Route::post('/ai-suggestions/{suggestion}/accept', [AiSuggestionController::class, 'accept'])
        ->name('ai-suggestions.accept');

    Route::post('/ai-suggestions/{suggestion}/postpone', [AiSuggestionController::class, 'postpone'])
        ->name('ai-suggestions.postpone');

    Route::post('/ai-suggestions/{suggestion}/archive', [AiSuggestionController::class, 'archive'])
        ->name('ai-suggestions.archive');

    Route::get('/crm', fn () => Inertia::render('CRM/Index'))
        ->middleware(['auth'])
        ->name('crm.index');

    Route::get('/help-bots', fn () => Inertia::render('HelpBots/Index'))
        ->middleware(['auth'])
        ->name('help-bots.index');
});


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
