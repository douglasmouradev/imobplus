<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateImovelApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('imovel')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $imobiliariaId = TenantContext::id();

        return [
            'titulo' => ['sometimes', 'string', 'max:160'],
            'tipo' => ['sometimes', Rule::enum(TipoImovel::class)],
            'finalidade' => ['sometimes', Rule::enum(FinalidadeImovel::class)],
            'status' => ['sometimes', Rule::enum(StatusImovel::class)],
            'descricao' => ['nullable', 'string', 'max:5000'],
            'valor' => ['sometimes', 'numeric', 'min:0'],
            'area_m2' => ['nullable', 'numeric', 'min:0'],
            'quartos' => ['nullable', 'integer', 'min:0'],
            'banheiros' => ['nullable', 'integer', 'min:0'],
            'vagas' => ['nullable', 'integer', 'min:0'],
            'corretor_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'cidade' => ['sometimes', 'string', 'max:100'],
            'bairro' => ['sometimes', 'string', 'max:100'],
            'publicado' => ['boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function patchAttributes(): array
    {
        $data = [];

        foreach (['titulo', 'descricao', 'valor', 'area_m2', 'quartos', 'banheiros', 'vagas', 'corretor_id', 'cidade', 'bairro'] as $field) {
            if ($this->has($field)) {
                $data[$field] = $this->input($field);
            }
        }

        foreach (['tipo', 'finalidade', 'status'] as $enum) {
            if ($this->filled($enum)) {
                $data[$enum] = $this->enum($enum, match ($enum) {
                    'tipo' => TipoImovel::class,
                    'finalidade' => FinalidadeImovel::class,
                    'status' => StatusImovel::class,
                });
            }
        }

        if ($this->has('publicado')) {
            $data['publicado_em'] = $this->boolean('publicado') ? now() : null;
        }

        return $data;
    }
}
