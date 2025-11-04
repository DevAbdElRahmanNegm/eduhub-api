<?php

namespace App\Exceptions\Enrollment;

use Exception;

class PricingPlanNotAvailableException extends Exception
{
    protected $message = 'This pricing plan is not yet available';
}
