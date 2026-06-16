<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;

class Modules extends Component
{
    public User $user;

    public function render()
    {
        $modulesProgress = $this->user->modulesProgress()->with('module', 'module.level')->get();

        return view('livewire.admin.users.modules', compact('modulesProgress'));
    }
}
