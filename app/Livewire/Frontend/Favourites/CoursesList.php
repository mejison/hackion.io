<?php

namespace App\Livewire\Frontend\Favourites;

use App\Models\Course;
use Livewire\Component;

class CoursesList extends Component
{
    protected $listeners = [
        'favourite-toggle' => 'refresh',
    ];

    public function render()
    {
        $courses = Course::getListFavouritedByUser(auth()->user());

        $completedCourses = [];
        if (auth()->user()) {
            $completedCourses = auth()->user()
                ->coursesProgress()
                ->whereIn('course_id', $courses->pluck('id')->toArray())
                ->where('progress', 100)
                ->pluck('course_id')
                ->toArray();
        }

        return view('livewire.frontend.favourites.courses-list', compact('courses', 'completedCourses'));
    }
}
