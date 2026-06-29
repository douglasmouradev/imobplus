<?php

namespace App\Http\Requests\Imoveis;

use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Support\ImovelCaracteristicas;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ImovelRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->isMethod('GET')) {
            return true;
        }

        return $this->user()?->can('imoveis.gerenciar') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        $imobiliariaId = TenantContext::id();

        return [
            'titulo' => ['required', 'string', 'max:160'],
            'tipo' => ['required', Rule::enum(TipoImovel::class)],
            'finalidade' => ['required', Rule::enum(FinalidadeImovel::class)],
            'status' => ['required', Rule::enum(StatusImovel::class)],
            'descricao' => ['nullable', 'string', 'max:5000'],
            'valor' => ['required', 'numeric', 'min:0'],
            'valor_condominio' => ['nullable', 'numeric', 'min:0'],
            'valor_iptu' => ['nullable', 'numeric', 'min:0'],
            'area_m2' => ['nullable', 'numeric', 'min:0'],
            'quartos' => ['nullable', 'integer', 'min:0', 'max:50'],
            'banheiros' => ['nullable', 'integer', 'min:0', 'max:50'],
            'vagas' => ['nullable', 'integer', 'min:0', 'max:50'],
            'corretor_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'video_url' => ['nullable', 'url', 'max:500'],
            'tour_virtual_url' => ['nullable', 'url', 'max:500'],
            'publicado' => ['boolean'],
            'cep' => ['required', 'string', 'max:9'],
            'logradouro' => ['required', 'string', 'max:180'],
            'numero' => ['required', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:80'],
            'bairro' => ['required', 'string', 'max:100'],
            'cidade' => ['required', 'string', 'max:100'],
            'uf' => ['required', 'string', 'size:2'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'caracteristicas' => ['nullable', 'array'],
            'caracteristicas.*' => ['string', Rule::in(array_keys(ImovelCaracteristicas::opcoes()))],
            'fotos' => ['nullable', 'array', 'max:20'],
            'fotos.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'valor' => $this->parseMoney($this->input('valor')),
            'valor_condominio' => $this->parseMoney($this->input('valor_condominio')),
            'valor_iptu' => $this->parseMoney($this->input('valor_iptu')),
            'publicado' => $this->boolean('publicado'),
            'uf' => strtoupper((string) $this->input('uf')),
        ]);
    }

    protected function parseMoney(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (string) $value;
        }

        $normalized = preg_replace('/[^\d,.]/', '', (string) $value);

        if ($normalized === '' || $normalized === null) {
            return null;
        }

        if (str_contains($normalized, ',')) {
            $normalized = str_replace('.', '', $normalized);
            $normalized = str_replace(',', '.', $normalized);
        }

        return $normalized;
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
            'status' => $this->enum('status', StatusImovel::class),
            'descricao' => $this->input('descricao'),
            'valor' => $this->input('valor'),
            'area_m2' => $this->input('area_m2'),
            'quartos' => $this->input('quartos'),
            'banheiros' => $this->input('banheiros'),
            'vagas' => $this->input('vagas'),
            'corretor_id' => $this->input('corretor_id'),
            'video_url' => $this->input('video_url'),
            'tour_virtual_url' => $this->input('tour_virtual_url'),
            'publicado_em' => $this->boolean('publicado') ? now() : null,
            'endereco' => [
                'cep' => $this->string('cep')->toString(),
                'logradouro' => $this->string('logradouro')->toString(),
                'numero' => $this->string('numero')->toString(),
                'complemento' => $this->input('complemento'),
                'bairro' => $this->string('bairro')->toString(),
                'cidade' => $this->string('cidade')->toString(),
                'uf' => $this->string('uf')->toString(),
            ],
            'cidade' => $this->string('cidade')->toString(),
            'bairro' => $this->string('bairro')->toString(),
            'latitude' => $this->input('latitude'),
            'longitude' => $this->input('longitude'),
            'caracteristicas' => [
                'itens' => array_values($this->input('caracteristicas', [])),
                'valor_condominio' => $this->input('valor_condominio'),
                'valor_iptu' => $this->input('valor_iptu'),
            ],
        ];
    }
}
