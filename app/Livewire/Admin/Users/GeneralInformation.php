<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;

class GeneralInformation extends Component
{
    public $user;

    public function mount()
    {
        $this->user->loadCount([
            'coursesProgress as solved_courses_count' => function ($query) {
                return $query->where('progress', 100);
            },
            'modulesProgress as solved_modules_count' => function ($query) {
                return $query->where('progress', 100);
            },
            'solvedLaboratoryInstances as solved_laboratories_count',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.users.general-information');
    }
}
