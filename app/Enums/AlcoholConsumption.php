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
        return __('enums.alcohol_consumption.'.strtolower($this->name));
    }
}
