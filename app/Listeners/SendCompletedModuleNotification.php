<?php

namespace App\Listeners;

use App\Events\Completed\ModuleCompleted;
use App\Notifications\User\Notification;

class SendCompletedModuleNotification
{
    /**
     * Handle the event.
     */
    public function handle(ModuleCompleted $event): void
    {
        if ($event->user && $event->module) {
            $event->user->notify(
                new Notification([
                    'content' => __('notifications.successfully_completed_module').' "'.$event->module->title.'"',
                ])
            );
        }
    }
}
