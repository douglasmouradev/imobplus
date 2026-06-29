<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreImovelApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('imoveis.gerenciar') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $imobiliariaId = TenantContext::id();

        return [
            'titulo' => ['required', 'string', 'max:160'],
            'tipo' => ['required', Rule::enum(TipoImovel::class)],
            'finalidade' => ['required', Rule::enum(FinalidadeImovel::class)],
            'status' => ['sometimes', Rule::enum(StatusImovel::class)],
            'descricao' => ['nullable', 'string', 'max:5000'],
            'valor' => ['required', 'numeric', 'min:0'],
            'area_m2' => ['nullable', 'numeric', 'min:0'],
            'quartos' => ['nullable', 'integer', 'min:0'],
            'banheiros' => ['nullable', 'integer', 'min:0'],
            'vagas' => ['nullable', 'integer', 'min:0'],
            'corretor_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'cidade' => ['required', 'string', 'max:100'],
            'bairro' => ['required', 'string', 'max:100'],
            'endereco' => ['nullable', 'array'],
            'publicado' => ['boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function imovelAttributes(): array
    {
        return [
            'titulo' => $this->string('titulo')->toString(),
            'tipo' => $this->enum('tipo', TipoImovel::class),
            'finalidade' => $this->enum('finalidade', FinalidadeImovel::class),
            'status' => $this->enum('status', StatusImovel::class) ?? StatusImovel::Disponivel,
            'descricao' => $this->input('descricao'),
            'valor' => $this->input('valor'),
            'area_m2' => $this->input('area_m2'),
            'quartos' => $this->input('quartos'),
            'banheiros' => $this->input('banheiros'),
            'vagas' => $this->input('vagas'),
            'corretor_id' => $this->input('corretor_id'),
            'cidade' => $this->string('cidade')->toString(),
            'bairro' => $this->string('bairro')->toString(),
            'endereco' => $this->input('endereco', []),
            'publicado_em' => $this->boolean('publicado') ? now() : null,
            'imobiliaria_id' => TenantContext::id(),
        ];
    }
}
