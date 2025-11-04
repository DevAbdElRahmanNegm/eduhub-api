<?php

namespace App\Repositories\Interfaces;

interface EnrollmentRepositoryInterface
{
    public function createEnrollment($data);

    public function getEnrollmentsByCourseAndUser($courseId, $userId);
}
