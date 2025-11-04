<?php

namespace App\Repositories;

use App\Models\PricingPlan;
use App\Repositories\Interfaces\PricingPlanRepositoryInterface;

class PricingPlanRepository implements PricingPlanRepositoryInterface
{
    public function findById($id)
    {
        return PricingPlan::find($id);
    }

    public function findActivePlanForCourse($planId, $courseId)
    {
        return PricingPlan::where('id', $planId)
            ->where('course_id', $courseId)
            ->where('is_active', true)
            ->first();
    }
}
