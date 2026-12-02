<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case PENDING = 'pending';
    case ATTENDED = 'attended';
    case NOT_ATTENDED = 'not_attended';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'قيد الانتظار',
            self::ATTENDED => 'حضر',
            self::NOT_ATTENDED => 'لم يحضر',
        };
    }
}
