<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersList extends Component
{
    use WithPagination;

    public $search;

    public $active;

    public $selectAll;

    public $selectedUser;

    public $selectedIds = [];

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $ids = User::query()
                ->withTrashed()
                ->withoutRole('admin')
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

    public function selectUser($id)
    {
        $this->selectedUser = User::withTrashed()->find($id);
        $this->dispatch('open-modal', ['modal' => '#modalDeleteUser']);
    }

    public function bulkActivate()
    {
        User::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->restore();
        $this->selectedIds = [];
    }

    public function bulkDeactivate()
    {
        User::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->delete();
        $this->selectedIds = [];
    }

    public function deleteUser()
    {
        $this->selectedUser->modules()->update(['author_id' => 1]);
        $this->selectedUser->courses()->update(['author_id' => 1]);

        if (!empty($this->selectedUser->favorites)) {
            $this->selectedUser->favorites()->delete();
        }

        if (!empty($this->selectedUser->coursesProgress)) {
            $this->selectedUser->coursesProgress()->delete();
        }

        if (!empty($this->selectedUser->modulesProgress)) {
            $this->selectedUser->modulesProgress()->delete();
        }

        if (!empty($this->selectedUser->ranking)) {
            $this->selectedUser->ranking()->delete();
        }

        if (!empty($this->selectedUser->completedLessons)) {
            $this->selectedUser->completedLessons()->delete();
        }

        $this->selectedUser->forceDelete();
    }

    public function render()
    {
        $users = User::query()
            ->withTrashed()
            ->withoutRole('admin')
            ->when(!is_null($this->active), function ($query) {
                if ($this->active) {
                    $query->where('deleted_at', null);
                } else {
                    $query->where('deleted_at', '!=', null);
                }
            })
            ->when(!empty($this->search), function ($query) {
                return $query->where(function ($query) {
                    return $query
                        ->where('first_name', 'like', $this->search.'%')
                        ->orWhere('last_name', 'like', $this->search.'%')
                        ->orWhere('username', 'like', $this->search.'%')
                        ->orWhere('email', 'like', $this->search.'%');
                });
            })
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.admin.users-list', compact('users'));
    }
}
