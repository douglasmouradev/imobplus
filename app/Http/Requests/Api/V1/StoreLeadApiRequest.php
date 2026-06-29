<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('api:write') ?? false;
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
            'origem' => ['nullable', Rule::enum(LeadOrigem::class)],
            'estagio' => ['nullable', Rule::enum(LeadEstagio::class)],
            'observacoes' => ['nullable', 'string', 'max:5000'],
            'imovel_id' => [
                'nullable',
                Rule::exists('imoveis', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
        ];
    }
}
