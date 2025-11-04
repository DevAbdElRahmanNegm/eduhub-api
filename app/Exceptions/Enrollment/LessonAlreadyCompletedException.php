<?php

namespace App\Exceptions\Enrollment;

use Exception;

class LessonAlreadyCompletedException extends Exception
{
    protected $message = 'This lesson is already completed';

    protected $code = 409;
}
