<?php

namespace App\Enums;

enum AlcoholConsumption: string
{
    case Never = 'never';
    case Occasional = 'occasional';
    case Regular = 'regular';
    case Heavy = 'heavy';

    public function label(): string
    {
        return match ($this) {
            self::Never => __('Jamais'),
            self::Occasional => __('Occasionnel'),
            self::Regular => __('Régulier'),
            self::Heavy => __('Important'),
        };
    }
}
