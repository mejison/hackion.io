<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class Alerts extends Component
{
    public $title;

    public $message;

    public $type;

    public $show = false;

    public $timeout = 5000; // delay after opening

    #[On('alert')]
    public function onAlert($data)
    {
        $this->message = $data['message'] ?? '';
        $this->type = $data['type'] ?? 'success';
        $this->title = $data['title'] ?? 'Successfully!';

        $this->show = true;
    }

    #[On('close')]
    public function onClose()
    {
        $this->show = false;
        $this->message = '';
    }

    public function render()
    {
        return view('livewire.alerts');
    }
}
