<?php

namespace App\Livewire\Frontend\Account\Settings;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class ChangePassword extends Component
{
    public $currentPassword;

    public $newPassword;

    public $passwordConfirmation;

    public $successMessage;

    public function changePassword()
    {
        $this->validate([
            'currentPassword' => [
                'required', function ($attribute, $value, $fail) {
                    if (!Hash::check($value, auth()->user()->password)) {
                        return $fail(__('messages.password_is_incorrect'));
                    }

                    return true;
                }
            ],
            'newPassword' => ['required', 'string', Password::default(), 'same:passwordConfirmation'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->passwordConfirmation = '';

        $this->successMessage = true;
        $this->dispatch('alert', ['type' => 'success', 'message' => __('messages.password_successfully_changed')]);
    }

    public function render()
    {
        return view('livewire.frontend.account.settings.change-password');
    }
}
