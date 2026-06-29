<?php

namespace App\Enums;

enum LeadInteracaoTipo: string
{
    case Nota = 'nota';
    case Ligacao = 'ligacao';
    case Email = 'email';
    case Whatsapp = 'whatsapp';
    case Reuniao = 'reuniao';

    public function label(): string
    {
        return match ($this) {
            self::Nota => 'Nota',
            self::Ligacao => 'Ligação',
            self::Email => 'E-mail',
            self::Whatsapp => 'WhatsApp',
            self::Reuniao => 'Reunião',
        };
    }
}
