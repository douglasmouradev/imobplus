<?php

namespace App\Enums;

enum ContratoStatus: string
{
    case Rascunho = 'rascunho';
    case Ativo = 'ativo';
    case Encerrado = 'encerrado';
    case Cancelado = 'cancelado';

    public function label(): string
    {
        return match ($this) {
            self::Rascunho => 'Rascunho',
            self::Ativo => 'Ativo',
            self::Encerrado => 'Encerrado',
            self::Cancelado => 'Cancelado',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Rascunho => 'accent',
            self::Ativo => 'success',
            self::Encerrado => 'warning',
            self::Cancelado => 'danger',
        };
    }
}
