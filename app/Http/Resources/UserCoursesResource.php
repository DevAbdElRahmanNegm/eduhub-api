<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCoursesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'course_id' => $this->course->id,
            'price_paid' => $this->price_paid,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'enrolled_at' => $this->enrolled_at,
            'course' => $this->course,
        ];
    }
}
