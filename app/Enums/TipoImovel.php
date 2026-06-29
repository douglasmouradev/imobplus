<?php

namespace App\Enums;

enum TipoImovel: string
{
    case Apartamento = 'apartamento';
    case Casa = 'casa';
    case Cobertura = 'cobertura';
    case Terreno = 'terreno';
    case Comercial = 'comercial';
    case Rural = 'rural';

    public function label(): string
    {
        return match ($this) {
            self::Apartamento => 'Apartamento',
            self::Casa => 'Casa',
            self::Cobertura => 'Cobertura',
            self::Terreno => 'Terreno',
            self::Comercial => 'Comercial',
            self::Rural => 'Rural',
        };
    }
}
