<?php

namespace App\Repositories\Interfaces;

interface PricingPlanRepositoryInterface
{
    public function findById($id);

    public function findActivePlanForCourse($planId, $courseId);
}
