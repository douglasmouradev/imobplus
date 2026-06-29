<?php

namespace App\Enums;

enum TipoCliente: string
{
    case Comprador = 'comprador';
    case Vendedor = 'vendedor';
    case Locatario = 'locatario';
    case Proprietario = 'proprietario';
    case Investidor = 'investidor';

    public function label(): string
    {
        return match ($this) {
            self::Comprador => 'Comprador',
            self::Vendedor => 'Vendedor',
            self::Locatario => 'Locatário',
            self::Proprietario => 'Proprietário',
            self::Investidor => 'Investidor',
        };
    }
}
