<?php

namespace App\Listeners;

use App\Events\Completed\LaboratoryCompleted;
use App\Notifications\User\Notification;

class SendCompletedLaboratoryNotification
{
    /**
     * Handle the event.
     */
    public function handle(LaboratoryCompleted $event): void
    {
        if ($event->user && $event->laboratory) {
            $event->user->notify(
                new Notification([
                    'content' => __('notifications.successfully_completed_laboratory').' "'.$event->laboratory->title.'"',
                ])
            );
        }
    }
}
