<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseProgressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'course_id' => $this['course_id'],
            'total_lessons' => $this['total_lessons'],
            'completed_lessons' => $this['completed_lessons'],
            'progress_percentage' => $this['progress_percentage'],
            'lessons' => $this->transformLessons($this['lessons']),
        ];
    }

    private function transformLessons($lessons)
    {
        return $lessons->map(fn ($progress) => [
            'lesson_id' => $progress->lesson->id,
            'title' => $progress->lesson->title,
            'type' => $progress->lesson->type,
            'is_completed' => (bool) $progress->is_completed,
            'quiz_score' => $progress->quiz_score,
        ]);
    }
}
