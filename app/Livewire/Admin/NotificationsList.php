<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Notifications\User\AdminNotification;
use Illuminate\Support\Facades\Config;
use Livewire\Component;
use Livewire\Notification;
use Livewire\WithPagination;

class NotificationsList extends Component
{
    use WithPagination;

    public $types = [
        'toast' => 'Toast Notification',
        'modal' => 'Modal PopUp',
    ];

    public $type = 'toast';

    public $description = '';

    public $headerTopBarToggle = false;

    public $headerTopBarDescription = '';

    public $message = '';

    public function updatedHeaderTopBarToggle()
    {
        $this->dispatch('reset');
    }

    public function updatedHheaderTopBarDescription()
    {
        $this->dispatch('reset');
    }

    public function mount()
    {
        $this->headerTopBarToggle = (boolean) db_config('topbar_alert_enable');
        $this->headerTopBarDescription = db_config('topbar_alert_description');
    }

    public function updateTopBarConfiguration()
    {
        db_config('topbar_alert_enable', $this->headerTopBarToggle);
        db_config('topbar_alert_description', $this->headerTopBarDescription);
        $this->dispatch('reset');
    }

    public function sendNotification()
    {
        $this->resetErrorBag();
        $this->resetValidation();

        if (!$this->description) {
            $this->addError('description', 'Description field is required');
            $this->dispatch('reset');
            return;
        }

        $users = User::get();
        $users->each(function ($user) {
            $user->notify(
                new AdminNotification([
                    'content' => [
                        'description' => $this->description,
                        'type' => $this->type
                    ]
                ])
            );
        });

        $this->type = 'toast';
        $this->description = '';

        $this->dispatch('reset');
    }

    public function render()
    {
        return view('livewire.admin.notifications-list');
    }
}
