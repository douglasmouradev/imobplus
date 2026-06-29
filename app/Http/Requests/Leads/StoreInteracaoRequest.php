<?php

namespace App\Http\Requests\Leads;

use App\Enums\LeadInteracaoTipo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInteracaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('lead')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tipo' => ['required', Rule::enum(LeadInteracaoTipo::class)],
            'conteudo' => ['required', 'string', 'max:2000'],
            'realizada_em' => ['nullable', 'date'],
        ];
    }
}
