<?php

namespace App\Enums;

enum IntakeFormStatus: string
{
    case Pending = 'pending';
    case Reviewed = 'reviewed';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('En attente de révision'),
            self::Reviewed => __('Révisé'),
            self::Approved => __('Approuvé'),
            self::Rejected => __('Rejeté'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Reviewed => 'info',
            self::Approved => 'success',
            self::Rejected => 'danger',
        };
    }
}
