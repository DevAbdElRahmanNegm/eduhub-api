<?php

namespace App\Exceptions\Enrollment;

use Exception;

class PrerequisiteNotCompletedException extends Exception
{
    protected $message = 'You must complete the prerequisite lesson first';

    protected $code = 422;
}
