<?php

namespace App\Http\Requests\Site;

use App\Rules\Turnstile;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicLeadRequest extends FormRequest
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
        $imobiliaria = TenantContext::get();

        return [
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'mensagem' => ['nullable', 'string', 'max:2000'],
            'consentimento' => ['accepted'],
            'imovel_id' => [
                'nullable',
                Rule::exists('imoveis', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliaria->id)),
            ],
            'cf-turnstile-response' => [new Turnstile],
        ];
    }
}
