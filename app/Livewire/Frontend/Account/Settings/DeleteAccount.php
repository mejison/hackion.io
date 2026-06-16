<?php

namespace App\Livewire\Frontend\Account\Settings;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class DeleteAccount extends Component
{
    public function deleteAccount()
    {
        $user = auth()->user();
        $this->removePhoto($user);
        $user->deleteAccount();
        $this->dispatch('alert', [
            'type' => 'success',
            'title' => __('messages.successfully'),
            'message' => __('messages.successfully_deleted_account')
        ]);
    }

    private function removePhoto($user)
    {
        if ($user->photo) {
            if (Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }
        }
    }

    public function render()
    {
        return view('livewire.frontend.account.settings.delete-account');
    }
}
