<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonCompleteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'lesson_id' => $this->lesson_id,
            'enrollment_id' => $this->enrollment_id,
            'is_completed' => $this->is_completed,
            'quiz_score' => $this->quiz_score,
            'completed_at' => $this->completed_at,
            'lesson' => $this->lesson,
        ];
    }
}
