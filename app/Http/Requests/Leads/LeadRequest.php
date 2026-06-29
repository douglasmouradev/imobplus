<?php

namespace App\Http\Requests\Leads;

use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('leads.gerenciar') ?? false;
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
            'origem' => ['required', Rule::enum(LeadOrigem::class)],
            'estagio' => ['required', Rule::enum(LeadEstagio::class)],
            'observacoes' => ['nullable', 'string', 'max:5000'],
            'imovel_id' => [
                'nullable',
                Rule::exists('imoveis', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'cliente_id' => [
                'nullable',
                Rule::exists('clientes', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'corretor_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function leadAttributes(): array
    {
        return [
            'nome' => $this->string('nome')->toString(),
            'email' => $this->input('email'),
            'telefone' => $this->input('telefone'),
            'origem' => $this->enum('origem', LeadOrigem::class),
            'estagio' => $this->enum('estagio', LeadEstagio::class),
            'observacoes' => $this->input('observacoes'),
            'imovel_id' => $this->input('imovel_id'),
            'cliente_id' => $this->input('cliente_id'),
            'corretor_id' => $this->input('corretor_id'),
        ];
    }
}
