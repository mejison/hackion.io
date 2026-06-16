<?php

namespace App\Livewire\Frontend\Courses;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class CoursesList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public $selectedLevels = [];

    public $selectedCategory;

    public $sortBy = '';

    public $selectedStatus = [];

    public $mounted = false;

    public function mount()
    {
        $this->selectedStatus = 'all';
    }

    public function updatingSelectedLevels()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function setCategory($id)
    {
        $this->selectedCategory = $id;
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::query()
            ->select('id', 'name', 'slug')
            ->forContent()
            ->active()
            ->whereHas('courses', function ($query) {
                $query->where('active', true);
            })->get();

        $levels = Level::forCourseFilter(
            $this->selectedCategory
        );

        if (!$this->mounted) {
            $this->selectedLevels = $levels->pluck('id')->toArray();
        }

        $courses = Course::getForList(
            categoryId: $this->selectedCategory,
            levels: $this->selectedLevels,
            status: $this->selectedStatus,
            sortBy: explode(':', $this->sortBy)
        );

        $completedCourses = [];
        if (auth()->user()) {
            $completedCourses = auth()->user()
                ->coursesProgress()
                ->whereIn('course_id', $courses->pluck('id')->toArray())
                ->where('progress', 100)
                ->pluck('course_id')
                ->toArray();
        }

        $unfinishedCount = Course::query()
            ->when(!empty($this->selectedLevels), function ($query) {
                return $query->whereIn('level_id', $this->selectedLevels);
            })
            ->when(!empty($this->selectedCategory), function ($query) {
                return $query->where('category_id', $this->selectedCategory);
            })
            ->when(auth()->id(), function ($query) {
                return $query->whereDoesntHave('progress', function ($query) {
                    return $query
                        ->where('user_id', auth()->id());
                });
            })
            ->where('active', true)
            ->count();

        $inProgressCount = Course::query()
            ->when(!empty($this->selectedLevels), function ($query) {
                return $query->whereIn('level_id', $this->selectedLevels);
            })
            ->when(!empty($this->selectedCategory), function ($query) {
                return $query->where('category_id', $this->selectedCategory);
            })
            ->when(auth()->id(), function ($query) {
                return $query->whereHas('progress', function ($query) {
                    return $query
                        ->where('user_id', auth()->id())
                        ->where('progress', '<', 100);
                });
            })
            ->where('active', true)
            ->count();

        $completedCount = Course::query()
            ->when(!empty($this->selectedLevels), function ($query) {
                return $query->whereIn('level_id', $this->selectedLevels);
            })
            ->when(!empty($this->selectedCategory), function ($query) {
                return $query->where('category_id', $this->selectedCategory);
            })
            ->when(auth()->id(), function ($query) {
                return $query->whereHas('progress', function ($query) {
                    return $query
                        ->where('user_id', auth()->id())
                        ->where('progress', 100);
                });
            })
            ->where('active', true)
            ->count();

        $this->mounted = true;

        return view('livewire.frontend.courses.courses-list', compact(
            'categories',
            'levels',
            'courses',
            'unfinishedCount',
            'inProgressCount',
            'completedCount',
            'completedCourses'
        ));
    }
}
