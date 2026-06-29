<?php

namespace App\Enums;

enum ComissaoStatusPagamento: string
{
    case Pendente = 'pendente';
    case Pago = 'pago';
    case Cancelado = 'cancelado';

    public function label(): string
    {
        return match ($this) {
            self::Pendente => 'Pendente',
            self::Pago => 'Pago',
            self::Cancelado => 'Cancelado',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Pendente => 'warning',
            self::Pago => 'success',
            self::Cancelado => 'danger',
        };
    }
}
