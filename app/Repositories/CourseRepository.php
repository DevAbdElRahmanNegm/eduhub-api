<?php

namespace App\Repositories;

use App\Models\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;

class CourseRepository implements CourseRepositoryInterface
{
    public function findById($id)
    {
        return Course::find($id);
    }

    public function getFilteredCourses($filters, $sort, $perPage = 10)
    {
        $query = Course::query();

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        $query->where('status', 'published');

        if ($sort) {
            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $sortColumn = ltrim($sort, '-');
            $query->orderBy($sortColumn, $direction);
        }

        return $query->paginate($perPage);
    }
}
