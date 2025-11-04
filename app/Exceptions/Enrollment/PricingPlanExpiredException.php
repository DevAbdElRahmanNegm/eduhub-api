<?php

namespace App\Exceptions\Enrollment;

use Exception;

class PricingPlanExpiredException extends Exception
{
    protected $message = 'This pricing plan has expired';
}
