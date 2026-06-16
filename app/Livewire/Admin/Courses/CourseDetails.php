<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;

class CourseDetails extends Component
{
    public $course;

    public $view = 'general-information';

    public function changeView($view)
    {
        $this->view = $view;
    }

    public function render()
    {
        return view('livewire.admin.courses.course-details');
    }
}
