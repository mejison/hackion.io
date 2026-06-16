<?php

namespace App\Livewire\Admin;

use App\Models\Lesson;
use Livewire\Component;
use Livewire\WithPagination;

class LessonsList extends Component
{
    use WithPagination;

    public $active;

    public $selectedIds = [];

    public $selectAll;

    public $selectedModel;

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $ids = Lesson::query()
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
        Lesson::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update(['active' => true]);
        $this->selectedIds = [];
    }

    public function bulkDeactivate()
    {
        Lesson::query()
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
        $this->selectedModel = Lesson::find($id);
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function render()
    {
        $lessons = Lesson::query()
            ->with([
                'module' => function ($query) {
                    return $query->select('id', 'title');
                },
                'section' => function ($query) {
                    return $query->select('id', 'title');
                },
            ])
            ->when(!is_null($this->active), function ($query) {
                return $query->where('active', $this->active);
            })
            ->paginate();

        return view('livewire.admin.lessons-list', compact('lessons'));
    }
}
