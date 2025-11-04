<?php

namespace App\Exceptions\Enrollment;

use Exception;

class InvalidPricingPlanException extends Exception
{
    protected $message = 'Invalid pricing plan for this course';
}
