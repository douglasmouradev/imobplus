<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Lead */
class LeadResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'telefone' => $this->telefone,
            'origem' => $this->origem?->value,
            'estagio' => $this->estagio?->value,
            'observacoes' => $this->observacoes,
            'imovel_id' => $this->imovel_id,
            'imovel' => $this->whenLoaded('imovel', fn () => [
                'id' => $this->imovel?->id,
                'titulo' => $this->imovel?->titulo,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
