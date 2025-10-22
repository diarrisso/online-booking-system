<?php

namespace App\Enums;

enum SmokingStatus: string
{
    case Never = 'never';
    case Former = 'former';
    case Current = 'current';

    public function label(): string
    {
        return match ($this) {
            self::Never => __('Jamais fumé'),
            self::Former => __('Ancien fumeur'),
            self::Current => __('Fumeur actuel'),
        };
    }
}
