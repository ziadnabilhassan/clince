<?php

namespace App\Enums;

enum DayOfWeek: string
{
    case SUNDAY = 'sunday';
    case MONDAY = 'monday';
    case TUESDAY = 'tuesday';
    case WEDNESDAY = 'wednesday';
    case THURSDAY = 'thursday';
    case FRIDAY = 'friday';
    case SATURDAY = 'saturday';

    /**
     * Get all values as an array for validation rules.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get Arabic name for the day (Optional Helper).
     */
    public function label(): string
    {
        return match ($this) {
            self::SUNDAY => 'الأحد',
            self::MONDAY => 'الاثنين',
            self::TUESDAY => 'الثلاثاء',
            self::WEDNESDAY => 'الأربعاء',
            self::THURSDAY => 'الخميس',
            self::FRIDAY => 'الجمعة',
            self::SATURDAY => 'السبت',
        };
    }
}
