<?php

namespace App\Enums;

enum LeadOrigem: string
{
    case Site = 'site';
    case WhatsApp = 'whatsapp';
    case Formulario = 'formulario';
    case Indicacao = 'indicacao';
    case Telefone = 'telefone';

    public function label(): string
    {
        return match ($this) {
            self::Site => 'Site',
            self::WhatsApp => 'WhatsApp',
            self::Formulario => 'Formulário',
            self::Indicacao => 'Indicação',
            self::Telefone => 'Telefone',
        };
    }
}
