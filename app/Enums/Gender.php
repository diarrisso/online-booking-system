<?php

namespace App\Enums;

enum Gender: string
{
    case MALE = 'male';
    case FEMALE = 'female';
    case OTHER = 'other';

    public function label(): string
    {
        return __('enums.gender.'.$this->value);
    }

    public static function values(): array
    {
        return array_map(static fn ($case) => $case->value, self::cases());
    }
}
