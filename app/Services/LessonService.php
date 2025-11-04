<?php

namespace App\Services;

use App\Exceptions\Enrollment\CourseNotFoundException;
use App\Exceptions\Enrollment\LessonAlreadyCompletedException;
use App\Exceptions\Enrollment\NotEnrolledException;
use App\Exceptions\Enrollment\PrerequisiteNotCompletedException;
use App\Models\Lesson;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;
use App\Repositories\Interfaces\ProgressRepositoryInterface;
use Carbon\Carbon;

class LessonService
{
    protected $progressRepository;

    protected $enrollmentRepository;

    protected $courseCompletionService;

    public function __construct(
        ProgressRepositoryInterface $progressRepository,
        EnrollmentRepositoryInterface $enrollmentRepository,
        CourseCompletionService $courseCompletionService
    ) {
        $this->progressRepository = $progressRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->courseCompletionService = $courseCompletionService;
    }

    public function completeLesson($user, $lessonId, $quizScore = null)
    {
        $lesson = Lesson::find($lessonId);

        $this->checkLessonFound($lesson);
        $enrollment = $this->enrollmentRepository->getEnrollmentsByCourseAndUser($lesson->course_id, $user->id);
        $this->userIsEnrolledCourse($enrollment);
        $this->checkLessonNotAlreadyCompleted($user->id, $lessonId);
        $this->checkPrerequisiteCompleted($user->id, $lesson);

        return \DB::transaction(function () use ($user, $lesson, $lessonId, $enrollment, $quizScore) {
            $progress = $this->progressRepository->findOrCreateProgress($user->id, $lessonId, $enrollment->id);

            $progress->update([
                'is_completed' => true,
                'quiz_score' => $quizScore,
                'completed_at' => Carbon::now(),
            ]);

            $this->courseCompletionService->checkAndAwardCertificate($user, $lesson->course_id);

            return $progress->fresh(['lesson:id,title,type']);
        });
    }

    private function userIsEnrolledCourse($enrollment)
    {
        if (! $enrollment) {
            throw new NotEnrolledException;
        }

        return true;
    }

    private function checkLessonFound($lesson)
    {
        if (! $lesson) {
            throw new CourseNotFoundException('Lesson not found');
        }

        return true;
    }

    private function checkLessonNotAlreadyCompleted($userId, $lessonId)
    {
        $progress = $this->progressRepository->findProgress($userId, $lessonId);

        if ($progress && $progress->is_completed) {
            throw new LessonAlreadyCompletedException;
        }

        return true;
    }

    private function checkPrerequisiteCompleted($userId, $lesson)
    {
        if (! $lesson->prerequisite_lesson_id) {
            return true;
        }

        $prerequisiteCompleted = $this->progressRepository->findProgress($userId, $lesson->prerequisite_lesson_id);

        if (! $prerequisiteCompleted || ! $prerequisiteCompleted->is_completed) {
            throw new PrerequisiteNotCompletedException;
        }

        return true;
    }
}
