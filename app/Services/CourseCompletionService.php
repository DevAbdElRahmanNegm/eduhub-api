<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\User;
use App\Notifications\CourseCompletedNotification;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Repositories\Interfaces\ProgressRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CourseCompletionService
{
    protected $courseRepository;

    protected $progressRepository;

    public function __construct(
        CourseRepositoryInterface $courseRepository,
        ProgressRepositoryInterface $progressRepository
    ) {
        $this->courseRepository = $courseRepository;
        $this->progressRepository = $progressRepository;
    }

    public function calculateCompletionPercentage($userId, $courseId): float
    {
        $course = $this->courseRepository->findById($courseId);
        if (! $course) {
            return 0;
        }

        $totalLessons = $course->lessons()->count();
        if ($totalLessons === 0) {
            return 0;
        }

        $completedLessons = $this->progressRepository->getCompletedCount($userId, $courseId);

        return round(($completedLessons / $totalLessons) * 100, 2);
    }

    public function checkAndAwardCertificate(User $user, $courseId): ?Certificate
    {
        $completionPercentage = $this->calculateCompletionPercentage($user->id, $courseId);

        if ($completionPercentage >= 100) {
            $existingCertificate = Certificate::where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->first();

            if ($existingCertificate) {
                return $existingCertificate;
            }

            return \DB::transaction(function () use ($user, $courseId) {
                $certificate = $this->awardCertificate($user, $courseId);
                $this->sendCompletionNotification($user, $certificate);

                return $certificate;
            });
        }

        return null;
    }

    private function awardCertificate(User $user, $courseId): Certificate
    {
        $certificateNumber = $this->generateCertificateNumber($user->id, $courseId);

        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $courseId,
            'certificate_number' => $certificateNumber,
        ]);

        Log::info('Certificate awarded', [
            'user_id' => $user->id,
            'course_id' => $courseId,
            'certificate_number' => $certificateNumber,
        ]);

        return $certificate;
    }

    private function generateCertificateNumber($userId, $courseId): string
    {
        $timestamp = Carbon::now()->format('YmdHis');

        return "CERT-{$courseId}-{$userId}-{$timestamp}";
    }

    private function sendCompletionNotification(User $user, Certificate $certificate): void
    {
        try {
            $user->notify(new CourseCompletedNotification($certificate));
        } catch (\Exception $e) {
            Log::error('Failed to send course completion notification', [
                'user_id' => $user->id,
                'certificate_id' => $certificate->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
