<?php

namespace App\Livewire\Frontend\Account\Settings;

use Livewire\Component;

class EmailVerification extends Component
{
    public function resendEmail()
    {
        $user = auth()->user();
        $user->sendEmailVerificationNotification();
        $this->dispatch('alert', ['type' => 'success', 'message' => __('messages.verification_link_sent')]);
    }
}
