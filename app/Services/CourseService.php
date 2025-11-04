<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\Enrollment\AlreadyEnrolledException;
use App\Exceptions\Enrollment\CourseNotFoundException;
use App\Exceptions\Enrollment\InvalidPricingPlanException;
use App\Exceptions\Enrollment\NotEnrolledException;
use App\Exceptions\Enrollment\PricingPlanExpiredException;
use App\Exceptions\Enrollment\PricingPlanNotAvailableException;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;
use App\Repositories\Interfaces\PricingPlanRepositoryInterface;
use App\Repositories\Interfaces\ProgressRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class CourseService
{
    protected $courseRepository;

    protected $enrollmentRepository;

    protected $pricingPlanRepository;

    protected $progressRepository;

    public function __construct(CourseRepositoryInterface $courseRepository,
        EnrollmentRepositoryInterface $enrollmentRepository,
        PricingPlanRepositoryInterface $pricingPlanRepository,
        ProgressRepositoryInterface $progressRepository)
    {
        $this->courseRepository = $courseRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->pricingPlanRepository = $pricingPlanRepository;
        $this->progressRepository = $progressRepository;
    }

    public function getCourses($filters, $sort)
    {
        $cacheKey = 'courses_'.md5(json_encode([$filters, $sort, request('page', 1)]));

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($filters, $sort) {
            return $this->courseRepository->getFilteredCourses($filters, $sort
            );
        });

    }

    public function enroll($user, $courseId, $pricingPlanId)
    {
        $course = $this->courseRepository->findById($courseId);
        $existEnrollment = $this->enrollmentRepository->getEnrollmentsByCourseAndUser($courseId, $user->id);
        $pricingPlan = $this->pricingPlanRepository->findActivePlanForCourse($pricingPlanId, $courseId);

        $this->checkCourseAvailableToEnroll($course, $existEnrollment, $pricingPlan);

        return \DB::transaction(function () use ($user, $course, $pricingPlan) {

            $enrollment = $this->enrollmentRepository->createEnrollment([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'pricing_plan_id' => $pricingPlan->id,
                'price_paid' => $pricingPlan->discount_price ?? $pricingPlan->price,
                'payment_status' => PaymentStatus::COMPLETED->value,
                'payment_method' => 'Cash',
                'enrolled_at' => Carbon::now(),
            ]);

            $this->invalidateCourseCache();

            return $enrollment;
        });
    }

    public function getCourseProgress($user, $courseId)
    {
        $course = $this->courseRepository->findById($courseId);
        $this->checkCourseFound($course);
        $this->userIsEnrolledCourse($user, $course->id);

        $lessonsCount = $course->lessons()->count();

        $completed = $this->progressRepository->getCompletedCount($user->id, $courseId);
        $progressRecords = $this->progressRepository->getUserCourseProgress($user->id, $courseId);

        $progressPercentage = round(($completed / $lessonsCount) * 100);

        return [
            'course_id' => $course->id,
            'total_lessons' => $lessonsCount,
            'completed_lessons' => $completed,
            'progress_percentage' => $progressPercentage,
            'lessons' => $progressRecords,
        ];
    }

    private function userIsEnrolledCourse($user, $courseId)
    {
        $isEnrolled = $this->enrollmentRepository->getEnrollmentsByCourseAndUser($courseId, $user->id);
        if (! $isEnrolled) {
            throw new NotEnrolledException;
        }

        return true;
    }

    private function checkCourseFound($course)
    {
        if (! $course) {
            throw new CourseNotFoundException;
        }

        return true;
    }

    private function checkCoursePublished($course)
    {
        if ($course->status !== CourseStatus::PUBLISHED) {
            throw new CourseNotFoundException;
        }

        return true;
    }

    private function checkCourseAvailableToEnroll($course, $existEnrollment, $pricingPlan)
    {
        $this->checkCourseFound($course);
        $this->checkCoursePublished($course);

        if ($existEnrollment) {
            throw new AlreadyEnrolledException;
        }

        if (! $pricingPlan) {
            throw new InvalidPricingPlanException;
        }

        if ($pricingPlan->valid_from && Carbon::parse($pricingPlan->valid_from)->isFuture()) {
            throw new PricingPlanNotAvailableException;
        }

        if ($pricingPlan->valid_until && Carbon::parse($pricingPlan->valid_until)->isPast()) {
            throw new PricingPlanExpiredException;
        }

        return true;
    }

    private function invalidateCourseCache(): void
    {
        Cache::store('redis')->tags(['courses'])->flush();
    }
}
