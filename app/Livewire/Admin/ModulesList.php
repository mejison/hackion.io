<?php

namespace App\Livewire\Admin;

use App\Models\Module;
use Livewire\Component;
use Livewire\WithPagination;

class ModulesList extends Component
{
    use WithPagination;

    public $active;

    public $selectedIds = [];

    public $selectAll;

    public $selectedModel;

    public $searchTerm;

    public $orderBy = 'id';

    public $orderType = 'desc';

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $ids = Module::query()
                ->when(!is_null($this->active), function ($query) {
                    return $query->where('active', $this->active);
                })
                ->pluck('id')
                ->toArray();
            $this->selectedIds = [];
            foreach ($ids as $id) {
                $this->selectedIds[$id] = true;
            }
        } else {
            $this->selectedIds = [];
        }
    }

    public function bulkActivate()
    {
        Module::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update(['active' => true]);
        $this->selectedIds = [];
    }

    public function bulkDeactivate()
    {
        Module::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update(['active' => false]);
        $this->selectedIds = [];
    }

    public function setActive(?bool $active = null)
    {
        $this->active = $active;
        $this->resetPage();
    }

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
        $modules = Module::query()
            ->with([
                'course' => function ($query) {
                    return $query->select('id', 'title');
                },
                'category' => function ($query) {
                    return $query->select('id', 'name');
                },
                'level' => function ($query) {
                    return $query->select('id', 'name');
                },
                'author' => function ($query) {
                    return $query->select('id', 'first_name', 'last_name');
                },
            ])
            ->withCount('lessons')
            ->when(!is_null($this->active), function ($query) {
                return $query->where('active', $this->active);
            })
            ->when(!empty($this->searchTerm), function ($query) {
                return $query->where(function ($query) {
                    return $query
                        ->where('title', 'like', $this->searchTerm.'%')
                        ->orWhereHas('course', function ($query) {
                            return $query->where('title', 'like', $this->searchTerm.'%');
                        })
                        ->orWhereHas('category', function ($query) {
                            return $query->where('name', 'like', $this->searchTerm.'%');
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.admin.modules-list', compact('modules'));
    }
}
