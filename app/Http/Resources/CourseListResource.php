<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'difficulty_level' => $this->difficulty_level,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateString(),
        ];
    }
}
