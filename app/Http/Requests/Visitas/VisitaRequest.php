<?php

namespace App\Http\Requests\Visitas;

use App\Enums\VisitaStatus;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitaRequest extends FormRequest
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
            'imovel_id' => [
                'required',
                Rule::exists('imoveis', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'lead_id' => [
                'required',
                Rule::exists('leads', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'corretor_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('imobiliaria_id', $imobiliariaId)),
            ],
            'agendada_para' => ['required', 'date', 'after:now'],
            'notas' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', Rule::enum(VisitaStatus::class)],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function visitaAttributes(): array
    {
        return [
            'imovel_id' => $this->integer('imovel_id'),
            'lead_id' => $this->integer('lead_id'),
            'corretor_id' => $this->integer('corretor_id'),
            'agendada_para' => $this->date('agendada_para'),
            'notas' => $this->input('notas'),
            'status' => $this->enum('status', VisitaStatus::class) ?? VisitaStatus::Pendente,
        ];
    }
}
