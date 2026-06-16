<?php

namespace App\Livewire\Frontend\Modules;

use App\Models\Category;
use App\Models\Level;
use App\Models\Module;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ModulesList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public $selectedLevels = [];

    public $selectedCategory;

    public $sortBy = '';

    public $selectedStatus;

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
            ->has('modules')
            ->get();

        $levels = Level::forModulesFilter(
            $this->selectedCategory
        );

        if (!$this->mounted) {
            $this->selectedLevels = $levels->pluck('id')->toArray();
        }

        $modules = Module::getList(
            categoryId: $this->selectedCategory,
            levels: $this->selectedLevels,
            status: $this->selectedStatus,
            sortBy: explode(':', $this->sortBy)
        );

        $completedModules = [];
        if (auth()->user()) {
            $completedModules = auth()->user()
                ->modulesProgress()
                ->whereIn('module_id', $modules->pluck('id')->toArray())
                ->where('progress', 100)
                ->pluck('module_id')
                ->toArray();
        }

        $unfinishedCount = Module::query()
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

        $inProgressCount = Module::query()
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

        $completedCount = Module::query()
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

        return view('livewire.frontend.modules.modules-list', compact(
            'categories',
            'levels',
            'modules',
            'inProgressCount',
            'completedCount',
            'unfinishedCount',
            'completedModules'
        ));
    }
}
