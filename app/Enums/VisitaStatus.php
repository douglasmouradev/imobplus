<?php

namespace App\Enums;

enum VisitaStatus: string
{
    case Pendente = 'pendente';
    case Confirmada = 'confirmada';
    case Realizada = 'realizada';
    case Cancelada = 'cancelada';

    public function label(): string
    {
        return match ($this) {
            self::Pendente => 'Pendente',
            self::Confirmada => 'Confirmada',
            self::Realizada => 'Realizada',
            self::Cancelada => 'Cancelada',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Pendente => 'warning',
            self::Confirmada => 'accent',
            self::Realizada => 'success',
            self::Cancelada => 'danger',
        };
    }
}
