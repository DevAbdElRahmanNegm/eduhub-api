<?php

namespace App\Repositories;

use App\Models\Progress;
use App\Repositories\Interfaces\ProgressRepositoryInterface;

class ProgressRepository implements ProgressRepositoryInterface
{
    public function getUserCourseProgress($userId, $courseId)
    {
        return Progress::where('user_id', $userId)
            ->whereHas('lesson', function ($query) use ($courseId) {
                $query->where('course_id', $courseId);
            })->with('lesson')->get();
    }

    public function getCompletedCount($userId, $courseId)
    {
        return Progress::where('user_id', $userId)->where('is_completed', true)
            ->whereHas('lesson', function ($query) use ($courseId) {
                $query->where('course_id', $courseId);
            })->count();
    }

    public function findOrCreateProgress($userId, $lessonId, $enrollmentId)
    {
        return Progress::firstOrCreate(
            ['user_id' => $userId, 'lesson_id' => $lessonId],
            ['enrollment_id' => $enrollmentId, 'started_at' => now()]
        );
    }

    public function findProgress($userId, $lessonId)
    {
        return Progress::where('user_id', $userId)->where('lesson_id', $lessonId)->first();
    }
}
