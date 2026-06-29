<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Cliente */
class ClienteResource extends JsonResource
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
            'tipo' => $this->tipo?->value,
            'corretor' => $this->whenLoaded('corretor', fn () => [
                'id' => $this->corretor?->id,
                'nome' => $this->corretor?->name,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
