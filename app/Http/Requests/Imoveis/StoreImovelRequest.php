<?php

namespace App\Http\Requests\Imoveis;

class StoreImovelRequest extends ImovelRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->baseRules();
    }
}
