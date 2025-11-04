<?php

namespace App\Repositories\Interfaces;

interface ProgressRepositoryInterface
{
    public function getUserCourseProgress($userId, $courseId);

    public function getCompletedCount($userId, $courseId);

    public function findOrCreateProgress($userId, $lessonId, $enrollmentId);

    public function findProgress($userId, $lessonId);
}
