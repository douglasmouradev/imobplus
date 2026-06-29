<?php

namespace App\Http\Controllers\Painel;

use App\Actions\Privacy\DeleteUserAccount;
use App\Actions\Privacy\ExportImobiliariaData;
use App\Actions\Privacy\ExportUserData;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class DataPrivacyController extends Controller
{
    public function export(Request $request, ExportUserData $action): Response
    {
        $user = $request->user();
        $data = $action->execute($user);

        AuditLog::query()->create([
            'user_id' => $user->id,
            'imobiliaria_id' => $user->imobiliaria_id,
            'acao' => 'privacidade.export',
            'metadata' => [
                'leads' => count($data['dados_operacionais']['leads'] ?? []),
                'clientes' => count($data['dados_operacionais']['clientes'] ?? []),
                'imoveis' => count($data['dados_operacionais']['imoveis'] ?? []),
            ],
            'ip_address' => $request->ip(),
        ]);

        return response(
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            200,
            [
                'Content-Type' => 'application/json; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="meus-dados-'.now()->format('Y-m-d').'.json"',
            ]
        );
    }

    public function exportOrganizacao(Request $request, ExportImobiliariaData $action): Response
    {
        $user = $request->user();
        abort_unless($user->hasRole('dono'), 403);

        $imobiliaria = $user->imobiliaria;
        abort_unless($imobiliaria, 404);

        $data = $action->execute($imobiliaria);

        AuditLog::query()->create([
            'user_id' => $user->id,
            'imobiliaria_id' => $imobiliaria->id,
            'acao' => 'privacidade.export_organizacao',
            'metadata' => [
                'imoveis' => count($data['imoveis'] ?? []),
                'leads' => count($data['leads'] ?? []),
            ],
            'ip_address' => $request->ip(),
        ]);

        return response(
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            200,
            [
                'Content-Type' => 'application/json; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="imobiliaria-'.$imobiliaria->subdominio.'-'.now()->format('Y-m-d').'.json"',
            ]
        );
    }

    public function destroy(Request $request, DeleteUserAccount $action): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
            'confirm_organization' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        AuditLog::query()->create([
            'user_id' => $user->id,
            'imobiliaria_id' => $user->imobiliaria_id,
            'acao' => 'privacidade.delete_account',
            'metadata' => [
                'confirm_organization' => $request->boolean('confirm_organization'),
                'role' => $user->getRoleNames()->first(),
            ],
            'ip_address' => $request->ip(),
        ]);

        $action->execute($user, $request->boolean('confirm_organization'));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('status', 'Sua conta foi excluída conforme solicitado.');
    }
}
