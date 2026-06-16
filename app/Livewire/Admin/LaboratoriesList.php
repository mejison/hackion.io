<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use Livewire\Component;
use Livewire\WithPagination;

class LaboratoriesList extends Component
{
    use WithPagination;

    public $active;

    public $selectedIds = [];

    public $selectAll;

    public $selectedModel;

    public $orderBy = 'id';

    public $orderType = 'desc';

    public function setOrderBy($field)
    {
        if ($this->orderBy == $field) {
            $this->orderType = $this->orderType == 'asc' ? 'desc' : 'asc';
        }
        $this->orderBy = $field;
    }

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $ids = Laboratory::query()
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
        Laboratory::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update(['active' => true]);
        $this->selectedIds = [];
    }

    public function bulkDeactivate()
    {
        Laboratory::query()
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
        $this->selectedModel = Laboratory::find($id);
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function render()
    {
        $laboratories = Laboratory::query()
            ->with([
                'category' => function ($query) {
                    return $query->select('id', 'name');
                },
            ])
            ->when(!is_null($this->active), function ($query) {
                return $query->where('active', $this->active);
            })
            ->orderByRelation($this->orderBy, $this->orderType)
            ->paginate();

        return view('livewire.admin.laboratories-list', compact('laboratories'));
    }
}
