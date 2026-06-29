<?php

namespace App\Support;

class ImovelCaracteristicas
{
    /**
     * @return array<string, string>
     */
    public static function opcoes(): array
    {
        return [
            'piscina' => 'Piscina',
            'churrasqueira' => 'Churrasqueira',
            'academia' => 'Academia',
            'varanda' => 'Varanda',
            'suite' => 'Suíte',
            'closet' => 'Closet',
            'ar_condicionado' => 'Ar-condicionado',
            'mobiliado' => 'Mobiliado',
            'aceita_pet' => 'Aceita pet',
            'portaria_24h' => 'Portaria 24h',
            'elevador' => 'Elevador',
            'jardim' => 'Jardim',
        ];
    }
}
