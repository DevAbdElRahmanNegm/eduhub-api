<?php

namespace App\Enums;

enum UserRole: string
{
    case STUDENT = 'student';
    case INSTRUCTOR = 'instructor';
    case ADMIN = 'admin';

    /**
     * Get all values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get the label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::STUDENT => 'Student',
            self::INSTRUCTOR => 'Instructor',
            self::ADMIN => 'Admin',
        };
    }
}
