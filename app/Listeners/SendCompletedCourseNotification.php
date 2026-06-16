<?php

namespace App\Listeners;

use App\Events\Completed\CourseCompleted;
use App\Notifications\User\Notification;

class SendCompletedCourseNotification
{
    /**
     * Handle the event.
     */
    public function handle(CourseCompleted $event): void
    {
        if ($event->user && $event->course) {
            $event->user->notify(
                new Notification([
                    'content' => __('notifications.successfully_completed_course').' "'.$event->course->title.'"',
                ])
            );
        }
    }
}
