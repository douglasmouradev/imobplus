<?php

namespace App\Http\Requests\Clientes;

use App\Enums\TipoCliente;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('clientes.gerenciar') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $imobiliariaId = TenantContext::id();

        return [
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'cpf_cnpj' => ['nullable', 'string', 'max:18'],
            'tipo' => ['required', Rule::enum(TipoCliente::class)],
            'observacoes' => ['nullable', 'string', 'max:5000'],
            'corretor_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'cep' => ['nullable', 'string', 'max:9'],
            'logradouro' => ['nullable', 'string', 'max:180'],
            'numero' => ['nullable', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:80'],
            'bairro' => ['nullable', 'string', 'max:100'],
            'cidade' => ['nullable', 'string', 'max:100'],
            'uf' => ['nullable', 'string', 'size:2'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('uf')) {
            $this->merge(['uf' => strtoupper((string) $this->input('uf'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function clienteAttributes(): array
    {
        $endereco = array_filter([
            'cep' => $this->input('cep'),
            'logradouro' => $this->input('logradouro'),
            'numero' => $this->input('numero'),
            'complemento' => $this->input('complemento'),
            'bairro' => $this->input('bairro'),
            'cidade' => $this->input('cidade'),
            'uf' => $this->input('uf'),
        ], fn ($v) => $v !== null && $v !== '');

        return [
            'nome' => $this->string('nome')->toString(),
            'email' => $this->input('email'),
            'telefone' => $this->input('telefone'),
            'cpf_cnpj' => $this->input('cpf_cnpj'),
            'tipo' => $this->enum('tipo', TipoCliente::class),
            'observacoes' => $this->input('observacoes'),
            'corretor_id' => $this->input('corretor_id'),
            'endereco' => $endereco ?: null,
        ];
    }
}
