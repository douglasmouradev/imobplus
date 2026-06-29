<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuracao\ConfiguracaoRequest;
use App\Models\AuditLog;
use App\Services\TenantContext;
use App\Support\CustomDomainVerifier;
use App\Support\MediaStorage;
use App\Support\TenantResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ConfiguracaoController extends Controller
{
    public function edit(): View
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();

        return view('painel.configuracoes.edit', [
            'imobiliaria' => $imobiliaria,
            'config' => $imobiliaria->configuracoes ?? [],
        ]);
    }

    public function update(ConfiguracaoRequest $request): RedirectResponse
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();
        $config = array_merge($imobiliaria->configuracoes ?? [], $request->configuracoes());

        if ($request->hasFile('logo')) {
            $path = MediaStorage::tenantPath($imobiliaria->id, 'branding/logo.'.$request->file('logo')->extension());
            MediaStorage::disk()->put($path, file_get_contents($request->file('logo')->getPathname()));
            $config['logo_path'] = $path;
        }

        if ($request->boolean('remover_logo')) {
            if ($old = $imobiliaria->config('logo_path')) {
                MediaStorage::disk()->delete($old);
            }
            unset($config['logo_path']);
        }

        $dominioNovo = $request->dominioCustom();
        $dominioAnterior = $imobiliaria->dominio_custom;

        $imobiliaria->update([
            'configuracoes' => $config,
            'dominio_custom' => $dominioNovo,
            'dominio_custom_verified_at' => $dominioNovo !== $dominioAnterior
                ? null
                : $imobiliaria->dominio_custom_verified_at,
        ]);

        \App\Support\TenantResolver::forget($imobiliaria);

        AuditLog::query()->create([
            'user_id' => $request->user()->id,
            'imobiliaria_id' => $imobiliaria->id,
            'acao' => 'configuracoes.update',
            'metadata' => array_keys($request->configuracoes()),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Configurações salvas.');
    }

    public function verifyDominio(): RedirectResponse
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();

        if (! $imobiliaria->dominio_custom) {
            return back()->with('status', 'Informe um domínio customizado primeiro.');
        }

        if (CustomDomainVerifier::verify($imobiliaria)) {
            $imobiliaria->update(['dominio_custom_verified_at' => now()]);
            TenantResolver::forget($imobiliaria);

            return back()->with('status', 'Domínio verificado com sucesso.');
        }

        return back()->with('status', 'DNS ainda não aponta para esta plataforma. Verifique A/CNAME.');
    }

    public function logo(): Response
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();
        $path = $imobiliaria->config('logo_path');

        abort_unless($path && MediaStorage::disk()->exists($path), 404);

        return response(MediaStorage::disk()->get($path), 200, [
            'Content-Type' => MediaStorage::disk()->mimeType($path) ?? 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
