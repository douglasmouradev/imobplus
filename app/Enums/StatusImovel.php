<?php

namespace App\Enums;

enum StatusImovel: string
{
    case Disponivel = 'disponivel';
    case Reservado = 'reservado';
    case Vendido = 'vendido';
    case Alugado = 'alugado';

    public function label(): string
    {
        return match ($this) {
            self::Disponivel => 'Disponível',
            self::Reservado => 'Reservado',
            self::Vendido => 'Vendido',
            self::Alugado => 'Alugado',
        };
    }
}
