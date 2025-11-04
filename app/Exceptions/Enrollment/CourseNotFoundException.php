<?php

namespace App\Exceptions\Enrollment;

use Exception;

class CourseNotFoundException extends Exception
{
    protected $message = 'Course not found';
}
