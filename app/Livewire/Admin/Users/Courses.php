<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;

class Courses extends Component
{
    public User $user;

    public function render()
    {
        $coursesProgress = $this->user->coursesProgress()->with('course', 'course.level')->get();

        return view('livewire.admin.users.courses', compact('coursesProgress'));
    }
}
