<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;

class UserDetails extends Component
{
    public $user;

    public $view = 'general-information';

    public function changeView($view)
    {
        $this->view = $view;
    }

    public function render()
    {
        return view('livewire.admin.users.user-details');
    }
}
