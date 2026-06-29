<?php

namespace App\Enums;

enum FinalidadeImovel: string
{
    case Venda = 'venda';
    case Aluguel = 'aluguel';

    public function label(): string
    {
        return match ($this) {
            self::Venda => 'Venda',
            self::Aluguel => 'Aluguel',
        };
    }
}
