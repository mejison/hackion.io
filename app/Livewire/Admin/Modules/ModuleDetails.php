<?php

namespace App\Livewire\Admin\Modules;

use Livewire\Component;

class ModuleDetails extends Component
{
    public $module;

    public $view = 'general-information';

    public function changeView($view)
    {
        $this->view = $view;
    }

    public function render()
    {
        return view('livewire.admin.modules.module-details');
    }
}
