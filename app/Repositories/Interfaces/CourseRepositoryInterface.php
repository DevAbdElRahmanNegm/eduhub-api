<?php

namespace App\Repositories\Interfaces;

interface CourseRepositoryInterface
{
    public function findById($id);

    public function getFilteredCourses($filters, $sort, $perPage = 10);
}
