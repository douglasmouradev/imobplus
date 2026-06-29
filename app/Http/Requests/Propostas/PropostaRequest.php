<?php

namespace App\Http\Requests\Propostas;

use App\Enums\PropostaStatus;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PropostaRequest extends FormRequest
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
            'imovel_id' => ['required', Rule::exists('imoveis', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId))],
            'lead_id' => ['required', Rule::exists('leads', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId))],
            'valor_proposto' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::enum(PropostaStatus::class)],
            'observacao' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
