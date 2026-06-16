<?php

namespace App\Livewire\Frontend\Account\Settings;

use Closure;
use Creativeorange\Gravatar\Facades\Gravatar;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class PersonalInformation extends Component
{
    use WithFileUploads;

    public $firstName;

    public $lastName;

    public $username;

    public $email;

    public $photo;

    public $photoType;

    public $photoUrl;

    public $successMessage;

    public function updatedPhoto()
    {
        $this->dispatch('photo-uploaded');
    }

    public function mount()
    {
        $user = auth()->user();
        $this->firstName = $user->first_name;
        $this->lastName = $user->last_name;
        $this->username = $user->username;
        $this->email = $user->email;

        $this->photoType = $user->profile_img_type ?? 'default';

        $this->photoUrl = $user->smallAvatar;
    }

    public function updatedPhotoType($value)
    {
        if ($value === 'gravatar') {
            $this->photoUrl = Gravatar::get($this->email);
        } elseif ($value === 'uploaded') {
            $user = auth()->user();
            $this->photoUrl = $user->photo ? Storage::url($user->photo ?? '') : '';
        } else {
            $this->photoUrl = auth()->user()->defaultAvatar();
        }

        $this->dispatch('profile-photo-change');
    }

    public function updatedEmail($value)
    {
        if ($this->photoType === 'gravatar') {
            $this->photoUrl = Gravatar::get($this->email);
        }
    }

    public function save()
    {
        $user = auth()->user();
        $oldUser = clone $user;

        $validated = $this->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'username' => 'required|unique:users,username,'.$user->id,
            'email' => 'required|unique:users,email,'.$user->id,
            'photo' => [
                'max:1024', function (string $attribute, mixed $value, Closure $fail) use ($user) {
                    if ($this->photoType === 'uploaded') {
                        if (!$user->photo && !$value) {
                            $fail("The {$attribute} field is required when photo type is {$this->photoType}.");
                        }
                    }
                }
            ],
            'photoType' => 'required|in:default,uploaded,gravatar',
        ]);

        $attributes = [
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'profile_img_type' => $validated['photoType'],
        ];

        if ($this->photoType === 'uploaded') {
            if ($this->photo) {
                $attributes['photo'] = $this->photo->store(path: 'public/photos');
                $this->removeOldPhoto($user);
            }
        }

        $user->update($attributes);

        if ($validated['email'] != $oldUser->email) {
            $user->sendEmailVerificationNotification();
            $user->email_verified_at = null;
            $user->update($attributes);
        }

        $this->successMessage = true;
        $this->dispatch('alert', ['type' => 'success', 'message' => __('messages.personal_information_updated')]);

        $this->dispatch('profile-photo-change');
    }

    private function removeOldPhoto($user)
    {
        if ($user->photo) {
            if (Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }
        }

        $this->dispatch('profile-photo-change');
    }

    public function render()
    {
        return view('livewire.frontend.account.settings.personal-information');
    }
}
