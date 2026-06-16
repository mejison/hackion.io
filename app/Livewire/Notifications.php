<?php

namespace App\Livewire;

use Livewire\Component;

class Notifications extends Component
{
    public $user;

    public $view = 'desktop';

    public function updateNotifications()
    {
        $this->render();
    }

    public function markAllAsRead()
    {
        $this->user
            ->getUnreadNotificationsTopBar()
            ->update([
                'read_at' => now()
            ]);
    }

    public function markAdminAsRead($notificationId)
    {
        $this->user
            ->getUnreadNotificationsFromAdmin()
            ->where('id', $notificationId)
            ->update([
                'read_at' => now()
            ]);
    }

    public function render()
    {
        return view('livewire.notifications');
    }
}
