<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImovelFoto extends Model
{
    protected $table = 'imovel_fotos';

    protected $fillable = [
        'imovel_id',
        'caminho',
        'thumb_caminho',
        'legenda',
        'ordem',
        'capa',
    ];

    protected function casts(): array
    {
        return [
            'capa' => 'boolean',
        ];
    }

    public function imovel(): BelongsTo
    {
        return $this->belongsTo(Imovel::class);
    }

    public function publicUrl(string $subdominio, bool $thumb = false): string
    {
        $params = [
            'subdominio' => $subdominio,
            'imovel' => $this->imovel_id,
            'foto' => $this->id,
        ];

        if ($thumb) {
            $params['size'] = 'thumb';
        }

        return route('site.imovel.foto', $params);
    }

    public function url(): string
    {
        return route('painel.imoveis.fotos.show', [
            'imovel' => $this->imovel_id,
            'foto' => $this->id,
        ]);
    }
}
