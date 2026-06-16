<?php

namespace App\Livewire\Frontend;

use Livewire\Component;

class Notifications extends Component
{
    public $user;

    public $view = 'desktop';

    public $notifications;

    public function updateNotifications()
    {
        $this->render();
    }

    public function markAllAsRead()
    {
        $this->user
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);
    }

    public function render()
    {
        $unreadNotificationsCount = count($this->notifications);

        return view('livewire.frontend.notifications', compact('unreadNotificationsCount'));
    }
}
