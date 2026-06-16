<?php

namespace App\Livewire\Frontend\Account\Settings;

use Livewire\Component;

class Privacy extends Component
{
    public $successMessage;

    public $isPrivate;

    public $allowEmailNotifications;

    public $allowMentions;

    public function mount()
    {
        $user = auth()->user();
        $this->isPrivate = $user->is_private;
        $this->allowEmailNotifications = $user->allow_email_notifications;
        $this->allowMentions = $user->allow_mentions;
    }

    public function save()
    {
        auth()->user()->update([
            'is_private' => $this->isPrivate,
            'allow_email_notifications' => $this->allowEmailNotifications,
            'allow_mentions' => $this->allowMentions,
        ]);

        $this->successMessage = true;
        $this->dispatch('alert', ['type' => 'success', 'message' => __('messages.privacy_settings_updated')]);
    }

    public function render()
    {
        return view('livewire.frontend.account.settings.privacy');
    }
}
