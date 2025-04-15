<?php


namespace App\Enums;


enum Gender: string
{
    case MALE = 'Männlich';
    case FEMALE = 'Weiblich';
    case DIVERS = 'Divers';

    public function label(): string
    {
        return match($this) {
            self::MALE => 'Männlich',
            self::FEMALE => 'Weiblich',
            self::DIVERS => 'Divers',
        };
    }

    public static function values(): array
    {
        return array_map(static fn($case) => $case->value, self::cases());
    }
}
