<?php

namespace App\Http\Controllers\Painel;

use App\Exceptions\AiServiceException;
use App\Http\Controllers\Controller;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Services\Ai\AiAssistantService;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function history(Request $request, AiAssistantService $ai): JsonResponse
    {
        $this->bootstrapTenantContext($request->user());

        return response()->json([
            'available' => AiAssistantService::isAvailable(),
            'mode' => AiAssistantService::isMockMode() ? 'local' : 'openai',
            'messages' => $ai->historyFor($request->user()),
        ]);
    }

    public function chat(Request $request, AiAssistantService $ai): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'contexto' => ['nullable', 'string', 'max:120'],
        ]);

        $this->bootstrapTenantContext($request->user());

        try {
            $reply = $ai->chatFor(
                $request->user(),
                $request->string('message')->toString(),
                $request->input('contexto'),
            );

            return response()->json(['reply' => $reply]);
        } catch (AiServiceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    private function bootstrapTenantContext(?User $user): void
    {
        if (! $user || $user->isSuperAdmin() || ! $user->imobiliaria_id || TenantContext::id()) {
            return;
        }

        $user->loadMissing('imobiliaria');

        if ($user->imobiliaria) {
            TenantContext::set($user->imobiliaria);
        }
    }

    public function imovelDescription(Request $request, AiAssistantService $ai): JsonResponse
    {
        $this->authorize('create', Imovel::class);

        $request->validate([
            'titulo' => ['nullable', 'string', 'max:160'],
            'tipo' => ['nullable', 'string'],
            'finalidade' => ['nullable', 'string'],
            'valor' => ['nullable'],
            'area_m2' => ['nullable'],
            'quartos' => ['nullable', 'integer'],
            'banheiros' => ['nullable', 'integer'],
            'vagas' => ['nullable', 'integer'],
            'cidade' => ['nullable', 'string'],
            'bairro' => ['nullable', 'string'],
            'uf' => ['nullable', 'string', 'max:2'],
            'caracteristicas' => ['nullable', 'array'],
        ]);

        try {
            $descricao = $ai->generateImovelDescription($request->only([
                'titulo', 'tipo', 'finalidade', 'valor', 'area_m2',
                'quartos', 'banheiros', 'vagas', 'cidade', 'bairro', 'uf', 'caracteristicas',
            ]));

            return response()->json(['descricao' => $descricao]);
        } catch (AiServiceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function imovelDescriptionFromModel(Imovel $imovel, AiAssistantService $ai): JsonResponse
    {
        $this->authorize('update', $imovel);

        try {
            return response()->json([
                'descricao' => $ai->generateImovelDescriptionFromModel($imovel),
            ]);
        } catch (AiServiceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function leadSuggestion(Lead $lead, AiAssistantService $ai): JsonResponse
    {
        $this->authorize('view', $lead);

        try {
            return response()->json($ai->suggestLeadFollowUp($lead));
        } catch (AiServiceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
