<?php

namespace App\Enums;

enum SmokingStatus: string
{
    case Never = 'never';
    case Former = 'former';
    case Current = 'current';

    public function label(): string
    {
        return __('enums.smoking_status.'.strtolower($this->name));
    }
}
