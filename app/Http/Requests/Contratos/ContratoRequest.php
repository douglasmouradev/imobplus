<?php

namespace App\Http\Requests\Contratos;

use App\Enums\ContratoStatus;
use App\Enums\ContratoTipo;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContratoRequest extends FormRequest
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
            'proposta_id' => ['nullable', Rule::exists('propostas', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId))],
            'tipo' => ['required', Rule::enum(ContratoTipo::class)],
            'status' => ['nullable', Rule::enum(ContratoStatus::class)],
            'inicio' => ['nullable', 'date'],
            'fim' => ['nullable', 'date', 'after_or_equal:inicio'],
            'locador_nome' => ['required', 'string', 'max:160'],
            'locador_documento' => ['nullable', 'string', 'max:20'],
            'locatario_nome' => ['required', 'string', 'max:160'],
            'locatario_documento' => ['nullable', 'string', 'max:20'],
            'valor' => ['required', 'numeric', 'min:0'],
            'clausulas' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function camposDinamicos(): array
    {
        return [
            'locador_nome' => $this->string('locador_nome')->toString(),
            'locador_documento' => $this->input('locador_documento'),
            'locatario_nome' => $this->string('locatario_nome')->toString(),
            'locatario_documento' => $this->input('locatario_documento'),
            'valor' => (float) $this->input('valor'),
            'clausulas' => $this->input('clausulas'),
        ];
    }
}
