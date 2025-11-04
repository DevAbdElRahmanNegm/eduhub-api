<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $certificate;

    public function __construct(Certificate $certificate)
    {
        $this->certificate = $certificate;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $course = $this->certificate->course;

        return (new MailMessage)
            ->subject('Congratulations! Course Completed')
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Congratulations on completing the course: '.$course->title)
            ->line('You have successfully completed all lessons and earned your certificate.')
            ->line('Certificate Number: '.$this->certificate->certificate_number)
            ->action('View Your Certificate', url('/certificates/'.$this->certificate->id))
            ->line('Keep learning and growing!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'certificate_id' => $this->certificate->id,
            'course_id' => $this->certificate->course_id,
            'certificate_number' => $this->certificate->certificate_number,
            'course_title' => $this->certificate->course->title,
        ];
    }
}
