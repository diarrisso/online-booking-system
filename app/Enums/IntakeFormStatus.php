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
        return __('enums.intake_form_status.'.strtolower($this->name));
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
