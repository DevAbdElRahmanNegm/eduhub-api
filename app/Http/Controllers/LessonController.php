<?php

namespace App\Http\Controllers;

use App\Exceptions\Enrollment\CourseNotFoundException;
use App\Exceptions\Enrollment\LessonAlreadyCompletedException;
use App\Exceptions\Enrollment\NotEnrolledException;
use App\Exceptions\Enrollment\PrerequisiteNotCompletedException;
use App\Http\Requests\CompleteLessonRequest;
use App\Services\LessonService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class LessonController extends Controller
{
    use ApiResponse;

    protected $lessonService;

    public function __construct(LessonService $lessonService)
    {
        $this->lessonService = $lessonService;
    }

    public function complete(CompleteLessonRequest $request, $id)
    {
        try {
            $progress = $this->lessonService->completeLesson(auth('api')->user(), $id, $request->quiz_score);

            return $this->successResponse(new \App\Http\Resources\LessonCompleteResource($progress), 'Lesson marked as completed successfully');
        } catch (NotEnrolledException $e) {
            return $this->errorResponse($e->getMessage(), 403);

        } catch (LessonAlreadyCompletedException $e) {
            return $this->errorResponse($e->getMessage(), 409);

        } catch (PrerequisiteNotCompletedException $e) {
            return $this->errorResponse($e->getMessage(), 422);

        } catch (CourseNotFoundException $e) {
            return $this->notFoundResponse($e->getMessage());

        } catch (\Throwable $e) {
            Log::error('Error completing lesson', [
                'error' => $e->getMessage(),
                'lesson_id' => $id,
                'user_id' => auth('api')->id(),
            ]);

            return $this->errorResponse('Unexpected error occurred', 500);
        }
    }
}
