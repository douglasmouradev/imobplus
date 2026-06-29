<?php

namespace Tests\Feature;

use App\Jobs\DeliverWebhookJob;
use App\Jobs\GeneratePropostaPdfJob;
use App\Jobs\ProcessImovelFotoJob;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Proposta;
use App\Models\WebhookEndpoint;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use App\Support\ProcessingStatus;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class JobsTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake(MediaStorage::diskName());
    }

    public function test_proposta_pdf_job_stores_file_and_clears_processing_flag(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'propostas'],
        ]);

        TenantContext::set($imobiliaria);

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'PDF Teste',
            'slug' => 'pdf-teste',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 300000,
            'endereco' => ['cidade' => 'SP', 'uf' => 'SP'],
        ]);

        $lead = Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $dono->id,
            'nome' => 'Lead PDF',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $proposta = Proposta::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'imovel_id' => $imovel->id,
            'lead_id' => $lead->id,
            'valor_proposto' => 500000,
            'status' => 'rascunho',
        ]);

        ProcessingStatus::markPdfGenerating('proposta', $proposta->id);

        (new GeneratePropostaPdfJob($proposta->id, $imobiliaria->id))->handle(app(\App\Actions\Documents\RenderPdf::class));

        $proposta->refresh();

        $this->assertNotNull($proposta->pdf_path);
        Storage::disk(MediaStorage::diskName())->assertExists($proposta->pdf_path);
        $this->assertFalse(ProcessingStatus::isPdfGenerating('proposta', $proposta->id));
    }

    public function test_foto_job_can_be_dispatched(): void
    {
        Queue::fake();

        ProcessImovelFotoJob::dispatch(1, 1, 'tmp/test.jpg');

        Queue::assertPushed(ProcessImovelFotoJob::class);
    }

    public function test_webhook_delivery_job_sends_http_request(): void
    {
        [$imobiliaria] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        Http::fake(['https://hooks.example.com/*' => Http::response('ok', 200)]);

        $endpoint = WebhookEndpoint::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'url' => 'https://hooks.example.com/imob',
            'secret' => 'test-secret',
            'events' => ['lead.created'],
            'ativo' => true,
        ]);

        (new DeliverWebhookJob($endpoint->id, 'lead.created', ['id' => 1]))->handle();

        Http::assertSent(fn ($request) => $request->url() === 'https://hooks.example.com/imob');
    }
}
