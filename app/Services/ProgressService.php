<?php

namespace App\Services;

use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Repositories\Interfaces\ProgressRepositoryInterface;

class ProgressService
{
    protected $courseRepository;

    protected $progressRepository;

    public function __construct(CourseRepositoryInterface $courseRepository, ProgressRepositoryInterface $progressRepository)
    {
        $this->courseRepository = $courseRepository;
        $this->progressRepository = $progressRepository;
    }

    public function getCourseProgress($user, $courseId)
    {
        $course = $this->courseRepository->findById($courseId);
        if (! $course) {
            return ['error' => 'Course not found', 'code' => 404];
        }

        $lessonsCount = $course->lessons()->count();
        if ($lessonsCount === 0) {
            return [
                'course_id' => $course->id,
                'total_lessons' => 0,
                'completed_lessons' => 0,
                'progress_percentage' => 0,
                'lessons' => [],
            ];
        }

        $completed = $this->progressRepository->getCompletedCount($user->id, $courseId);
        $progressRecords = $this->progressRepository->getUserCourseProgress($user->id, $courseId);

        $progressPercentage = round(($completed / $lessonsCount) * 100);

        return [
            'course_id' => $course->id,
            'total_lessons' => $lessonsCount,
            'completed_lessons' => $completed,
            'progress_percentage' => $progressPercentage,
            'lessons' => $progressRecords,
        ];
    }
}
