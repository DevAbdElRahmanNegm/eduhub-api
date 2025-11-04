<?php

namespace App\Http\Controllers;

use App\Exceptions\Enrollment\AlreadyEnrolledException;
use App\Exceptions\Enrollment\CourseNotFoundException;
use App\Exceptions\Enrollment\InvalidPricingPlanException;
use App\Exceptions\Enrollment\NotEnrolledException;
use App\Exceptions\Enrollment\PricingPlanExpiredException;
use App\Exceptions\Enrollment\PricingPlanNotAvailableException;
use App\Http\Requests\EnrollCourseRequest;
use App\Http\Resources\CourseListResource;
use App\Http\Resources\CourseProgressResource;
use App\Http\Resources\EnrollmentResource;
use App\Services\CourseService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    use ApiResponse;

    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function index(Request $request)
    {
        try {
            $filters = $request->input('filter', []);
            $sort = $request->input('sort', '-created_at');

            $courses = $this->courseService->getCourses($filters, $sort);

            return $this->successResponse([
                'data' => CourseListResource::collection($courses->items()),
                'meta' => [
                    'current_page' => $courses->currentPage(),
                    'last_page' => $courses->lastPage(),
                    'per_page' => $courses->perPage(),
                    'total' => $courses->total(),
                ],
            ], 'Courses retrieved successfully');

        } catch (\Throwable $e) {
            Log::error('Error fetching courses list', [
                'error' => $e->getMessage(),
                'filters' => $request->all(),
            ]);

            return $this->errorResponse('Unexpected error', 500);
        }
    }

    public function enroll(EnrollCourseRequest $request, $id)
    {
        try {
            $enroll = $this->courseService->enroll(auth('api')->user(), $id, $request->pricing_plan_id);

            return $this->createdResponse(new EnrollmentResource($enroll), 'Enrollment created successfully');

        } catch (CourseNotFoundException $e) {
            return $this->notFoundResponse($e->getMessage());

        } catch (AlreadyEnrolledException $e) {
            return $this->errorResponse($e->getMessage(), 409);

        } catch (InvalidPricingPlanException $e) {
            return $this->errorResponse($e->getMessage(), 422);

        } catch (PricingPlanNotAvailableException $e) {
            return $this->errorResponse($e->getMessage(), 422);

        } catch (PricingPlanExpiredException $e) {
            return $this->errorResponse($e->getMessage(), 422);

        } catch (\Throwable $e) {
            Log::error(
                'Error Enroll Course', ['error' => $e->getMessage(),
                    'course_id' => $id,
                    'user_id' => auth('api')->id(),
                    'pricing_plan_id' => $request->pricing_plan_id]);

            return $this->errorResponse('Unexpected error', 500);
        }
    }

    public function progress($id)
    {
        try {
            $progress = $this->courseService->getCourseProgress(auth('api')->user(), $id);

            return $this->successResponse(new CourseProgressResource($progress), 'Progress retrieve successfully');

        } catch (CourseNotFoundException $e) {
            return $this->notFoundResponse($e->getMessage());

        } catch (NotEnrolledException $e) {
            return $this->notFoundResponse($e->getMessage());

        } catch (\Throwable $e) {
            Log::error('Error course progress', [
                'error' => $e->getMessage(),
                'course_id' => $id,
                'user_id' => auth('api')->id(),
            ]);

            return $this->errorResponse('Unexpected error', 500);
        }
    }
}
