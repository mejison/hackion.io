<?php

namespace App\Livewire\Frontend\Laboratories;

use App\Models\Category;
use App\Models\Laboratory;
use App\Models\LaboratoryInstance;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class LaboratoriesList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public $orderBy;

    public $category;

    public function updatingOrderBy()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $sortBy = explode(':', $this->orderBy);

        $laboratories = Laboratory::query()
            ->active()
            ->with([
                'category' => function ($query) {
                    return $query->select('id', 'name');
                },
            ])
            ->when(!empty($this->category), function ($query) {
                return $query->where('category_id', $this->category);
            })
            ->when(!empty($sortBy[0]), function ($query) use ($sortBy) {
                return $query->orderBy($sortBy[0], $sortBy[1] ?? 'asc');
            })
            ->paginate();

        $completedLaboratories = [];
        if (auth()->id()) {
            $completedLaboratories = LaboratoryInstance::completedForUser(
                user: auth()->user(),
                ids: $laboratories->pluck('id')
            );
        }

        $categories = Category::query()
            ->forLabs()
            ->has('laboratories')
            ->select('id', 'name')
            ->get();

        return view('livewire.frontend.laboratories.laboratories-list', compact(
            'laboratories',
            'categories',
            'completedLaboratories'
        ));
    }
}
