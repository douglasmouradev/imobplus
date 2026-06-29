<?php

namespace App\Support;

class Money
{
    public static function format(float|string|null $value): string
    {
        if ($value === null || $value === '') {
            return 'R$ 0,00';
        }

        return 'R$ '.number_format((float) $value, 2, ',', '.');
    }

    public static function inputValue(float|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return number_format((float) $value, 2, ',', '.');
    }
}
