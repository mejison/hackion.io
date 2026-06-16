<?php

namespace App\Livewire;

use Livewire\Component;

class TopbarAlert extends Component
{
    public $description = '';

    public $enable = false;

    public function mount()
    {
        $this->enable = db_config('topbar_alert_enable');
        $this->description = db_config('topbar_alert_description');
    }

    public function render()
    {
        return view('livewire.frontend.topbar-alert');
    }
}
