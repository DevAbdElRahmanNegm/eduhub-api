<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserCoursesResource;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    use ApiResponse;

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function getUserCourses($id)
    {
        try {
            $courses = $this->userService->getUserCourses($id);

            return $this->successResponse(
                UserCoursesResource::collection($courses),
                'User courses retrieved successfully'
            );

        } catch (\Throwable $e) {
            Log::error('Error fetching user courses', [
                'error' => $e->getMessage(),
                'user_id' => $id,
            ]);

            return $this->errorResponse('Unexpected error', 500);
        }
    }
}
