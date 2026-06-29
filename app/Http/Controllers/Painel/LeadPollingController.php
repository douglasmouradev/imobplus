<?php

namespace App\Http\Controllers\Painel;

use App\Enums\LeadEstagio;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadPollingController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);

        $since = $request->date('since') ?? now()->subMinutes(5);

        $count = CorretorVisibility::scope(Lead::query(), $request->user())
            ->where('estagio', LeadEstagio::Novo)
            ->where('created_at', '>', $since)
            ->count();

        return response()->json([
            'novos_leads' => $count,
            'server_time' => now()->toIso8601String(),
        ]);
    }
}
