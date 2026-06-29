<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Imovel */
class ImovelResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'slug' => $this->slug,
            'tipo' => $this->tipo?->value,
            'finalidade' => $this->finalidade?->value,
            'status' => $this->status?->value,
            'valor' => $this->valor,
            'cidade' => $this->cidade,
            'bairro' => $this->bairro,
            'quartos' => $this->quartos,
            'area_m2' => $this->area_m2,
            'publicado_em' => $this->publicado_em?->toIso8601String(),
            'corretor' => $this->whenLoaded('corretor', fn () => [
                'id' => $this->corretor?->id,
                'nome' => $this->corretor?->name,
            ]),
            'fotos' => $this->whenLoaded('fotos', fn () => $this->fotos->map(fn ($foto) => [
                'id' => $foto->id,
                'capa' => $foto->capa,
                'ordem' => $foto->ordem,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
