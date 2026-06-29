<?php

namespace App\Http\Requests\Comissoes;

use App\Enums\ComissaoStatusPagamento;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComissaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $imobiliariaId = TenantContext::id();

        return [
            'corretor_id' => ['required', Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId))],
            'contrato_id' => ['nullable', Rule::exists('contratos', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId))],
            'valor' => ['required', 'numeric', 'min:0'],
            'percentual' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'vencimento' => ['nullable', 'date'],
            'status_pagamento' => ['nullable', Rule::enum(ComissaoStatusPagamento::class)],
        ];
    }
}
