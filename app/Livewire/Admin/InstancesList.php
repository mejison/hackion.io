<?php

namespace App\Livewire\Admin;

use App\Models\LaboratoryInstance;
use Livewire\Component;
use Livewire\WithPagination;

class InstancesList extends Component
{
    use WithPagination;

    public $search;

    public $active;

    public $selectAll;

    public $selectedInstance;

    public $selectedIds = [];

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
            $ids = LaboratoryInstance::query()
                ->withTrashed()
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

    public function setActive(?bool $active = null)
    {
        $this->active = $active;
        $this->resetPage();
    }

    public function selectInstance($id)
    {
        $this->selectedInstance = LaboratoryInstance::withTrashed()->find($id);
        $this->dispatch('open-modal', ['modal' => '#modalDeleteInstance']);
    }

    public function bulkActivate()
    {
        LaboratoryInstance::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->restore();
        $this->selectedIds = [];
    }

    public function bulkDeactivate()
    {
        LaboratoryInstance::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->delete();
        $this->selectedIds = [];
    }

    public function deleteInstance()
    {
        $this->selectedInstance->forceDelete();
    }

    public function render()
    {
        $instances = LaboratoryInstance::query()
            ->when(!is_null($this->active), function ($query) {
                if ($this->active) {
                    $query->where('deleted_at', null);
                } else {
                    $query->where('deleted_at', '!=', null);
                }
            })
            ->with(['laboratory', 'user'])
            ->withTrashed()
            ->orderByRelation($this->orderBy, $this->orderType)
            ->paginate();

        return view('livewire.admin.instances-list', compact('instances'));
    }
}
