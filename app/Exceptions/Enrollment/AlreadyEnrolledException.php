<?php

namespace App\Exceptions\Enrollment;

use Exception;

class AlreadyEnrolledException extends Exception
{
    protected $message = 'Already exist Enrollment';
}
