<?php

namespace App\Http\Requests\Imoveis;

class UpdateImovelRequest extends ImovelRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->baseRules();
    }
}
