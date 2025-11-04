<?php

namespace App\Enums;

enum LessonType: string
{
    case VIDEO = 'video';
    case TEXT = 'text';
    case QUIZ = 'quiz';

    /**
     * Get all values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get the label for the lesson type.
     */
    public function label(): string
    {
        return match ($this) {
            self::VIDEO => 'Video',
            self::TEXT => 'Text',
            self::QUIZ => 'Quiz',
        };
    }
}
