<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;

class GeneralInformation extends Component
{
    public $course;

    public function render()
    {
        return view('livewire.admin.courses.general-information');
    }
}
