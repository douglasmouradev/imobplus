<?php

namespace App\Http\Controllers\Painel;

use App\Actions\Leads\SendLeadWhatsApp;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadWhatsAppController extends Controller
{
    public function send(Request $request, Lead $lead, SendLeadWhatsApp $action): JsonResponse
    {
        $this->authorize('update', $lead);

        $request->validate([
            'mensagem' => ['required', 'string', 'max:2000'],
        ]);

        $result = $action->execute(
            $lead,
            $request->user(),
            $request->string('mensagem')->toString(),
        );

        return response()->json([
            'ok' => true,
            'mode' => $result['mode'],
            'sent' => $result['sent'],
            'url' => $result['url'],
        ]);
    }
}
