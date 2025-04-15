<?php


namespace App\Enums;

enum InsuranceType: string
{

    case STATUTORY = 'gesetzlich';
    case SELF_PAY = 'selbstzahler';
    case PRIVATE = 'private';


    public static function values(): array
    {
        return  array_map(static fn($case) => $case->value, self::cases());
    }
}
