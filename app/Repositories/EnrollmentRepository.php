<?php

namespace App\Repositories;

use App\Models\Enrollment;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;

class EnrollmentRepository implements EnrollmentRepositoryInterface
{
    public function createEnrollment($data)
    {
        return Enrollment::create([
            'user_id' => $data['user_id'],
            'course_id' => $data['course_id'],
            'pricing_plan_id' => $data['pricing_plan_id'] ?? null,
            'price_paid' => $data['price_paid'],
            'payment_status' => $data['payment_status'],
            'payment_method' => $data['payment_method'],
            'enrolled_at' => $data['enrolled_at'],
        ]);
    }

    public function getEnrollmentsByCourseAndUser($courseId, $userId)
    {
        return Enrollment::where('user_id', $userId)->where('course_id', $courseId)->first();
    }

    public function getUserCourses($userId)
    {
        return Enrollment::with('course')->where('user_id', $userId)->get();
    }
}
