<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;

class Laboratories extends Component
{
    public User $user;

    public function render()
    {
        $solvedLaboratoryInstances = $this->user->laboratoryInstances()->withTrashed()->with('laboratory')->get();

        return view('livewire.admin.users.laboratories', compact('solvedLaboratoryInstances'));
    }
}
