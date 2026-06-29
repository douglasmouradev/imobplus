<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    /**
     * @param  array<string, mixed>|null  $metadata
     */
    public static function log(string $acao, ?array $metadata = null, ?Model $alvo = null): void
    {
        $request = request();
        $user = $request?->user();

        if (! $user) {
            return;
        }

        AuditLog::query()->create([
            'user_id' => $user->id,
            'imobiliaria_id' => $user->imobiliaria_id,
            'acao' => $acao,
            'alvo_type' => $alvo ? $alvo::class : null,
            'alvo_id' => $alvo?->getKey(),
            'metadata' => $metadata,
            'ip_address' => $request instanceof Request ? $request->ip() : null,
        ]);
    }
}
