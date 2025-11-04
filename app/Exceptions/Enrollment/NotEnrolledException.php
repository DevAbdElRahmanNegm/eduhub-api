<?php

namespace App\Exceptions\Enrollment;

use Exception;

class NotEnrolledException extends Exception
{
    protected $message = 'You are not enrolled in this course.';
}
