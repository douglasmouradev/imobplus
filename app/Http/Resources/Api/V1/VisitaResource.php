<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Visita */
class VisitaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status?->value,
            'agendada_para' => $this->agendada_para?->toIso8601String(),
            'notas' => $this->notas,
            'imovel_id' => $this->imovel_id,
            'lead_id' => $this->lead_id,
            'corretor_id' => $this->corretor_id,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
