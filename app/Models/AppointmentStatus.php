<?php

namespace App\Models;

class AppointmentStatus
{
    public const PENDING = 'ausstehend';
    public const CONFIRMED = 'bestätigt';
    public const CANCELLED = 'abgesagt';
    public const COMPLETED = 'abgeschlossen';


    public static function getStatuses(): array
    {
        return [
            self::PENDING,
            self::CONFIRMED,
            self::CANCELLED,
            self::COMPLETED,
        ];
    }


    public static function isValidStatus(string $status): bool
    {
        return in_array($status, self::getStatuses(), true);
    }

}
