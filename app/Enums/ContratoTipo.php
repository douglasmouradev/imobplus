<?php

namespace App\Enums;

enum ContratoTipo: string
{
    case CompraVenda = 'compra_venda';
    case Locacao = 'locacao';
    case Administracao = 'administracao';

    public function label(): string
    {
        return match ($this) {
            self::CompraVenda => 'Compra e venda',
            self::Locacao => 'Locação',
            self::Administracao => 'Administração',
        };
    }
}
