<?php

namespace App\Enums;

enum PropostaStatus: string
{
    case Rascunho = 'rascunho';
    case Enviada = 'enviada';
    case Aceita = 'aceita';
    case Recusada = 'recusada';
    case Cancelada = 'cancelada';

    public function label(): string
    {
        return match ($this) {
            self::Rascunho => 'Rascunho',
            self::Enviada => 'Enviada',
            self::Aceita => 'Aceita',
            self::Recusada => 'Recusada',
            self::Cancelada => 'Cancelada',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Rascunho => 'accent',
            self::Enviada => 'warning',
            self::Aceita => 'success',
            self::Recusada, self::Cancelada => 'danger',
        };
    }
}
