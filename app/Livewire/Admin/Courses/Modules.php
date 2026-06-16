<?php

namespace App\Livewire\Admin\Courses;

use App\Models\Course;
use App\Models\Module;
use Livewire\Component;

class Modules extends Component
{
    public Course $course;

    public $selectedModel;

    public function selectModel($id)
    {
        $this->selectedModel = Module::find($id);
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function render()
    {
        $modules = $this->course
            ->modules()
            ->with('level')
            ->withCount('lessons')
            ->get();

        return view('livewire.admin.courses.modules', compact('modules'));
    }
}
