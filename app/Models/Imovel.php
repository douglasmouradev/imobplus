<?php

namespace App\Models;

use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Imovel extends Model
{
    use BelongsToImobiliaria, SoftDeletes;

    protected $table = 'imoveis';

    protected $fillable = [
        'imobiliaria_id',
        'corretor_id',
        'titulo',
        'slug',
        'tipo',
        'finalidade',
        'status',
        'descricao',
        'valor',
        'area_m2',
        'quartos',
        'banheiros',
        'vagas',
        'endereco',
        'cidade',
        'bairro',
        'latitude',
        'longitude',
        'caracteristicas',
        'video_url',
        'tour_virtual_url',
        'publicado_em',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoImovel::class,
            'finalidade' => FinalidadeImovel::class,
            'status' => StatusImovel::class,
            'valor' => 'decimal:2',
            'area_m2' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'endereco' => 'array',
            'caracteristicas' => 'array',
            'publicado_em' => 'datetime',
        ];
    }

    public function imobiliaria(): BelongsTo
    {
        return $this->belongsTo(Imobiliaria::class);
    }

    public function corretor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corretor_id');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(ImovelFoto::class)->orderBy('ordem');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * @return list<string>
     */
    public function caracteristicasItens(): array
    {
        $dados = $this->caracteristicas ?? [];

        if (isset($dados['itens']) && is_array($dados['itens'])) {
            return $dados['itens'];
        }

        return is_array($dados) && array_is_list($dados) ? $dados : [];
    }

    public function valorCondominio(): ?float
    {
        $valor = $this->caracteristicas['valor_condominio'] ?? null;

        return $valor !== null ? (float) $valor : null;
    }

    public function valorIptu(): ?float
    {
        $valor = $this->caracteristicas['valor_iptu'] ?? null;

        return $valor !== null ? (float) $valor : null;
    }

    public function enderecoCompleto(): string
    {
        $e = $this->endereco ?? [];

        return trim(sprintf(
            '%s, %s%s — %s/%s',
            $e['logradouro'] ?? '',
            $e['numero'] ?? '',
            isset($e['complemento']) && $e['complemento'] ? ' - '.$e['complemento'] : '',
            $e['bairro'] ?? '',
            $e['uf'] ?? '',
        ));
    }
}
