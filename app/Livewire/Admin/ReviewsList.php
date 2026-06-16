<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ReviewsList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public $search;

    public $approved;

    public $selectAll;

    public $selectedReview;

    public $selectedIds = [];

    public $type = 'course';

    public function __construct()
    {
        $type = collect(explode('-', request()->segment(1) ?? ''))->pop();
        $this->type = $type ?? $this->type;
    }

    public function getModel()
    {
        return app('App\\Models\\'.ucfirst($this->type).'Review');
    }

    public function getRouteBy($review)
    {
        return [$this->type.'s.show', $review->{$this->type}->slug];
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
            $ids = $this->getModel()->query()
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

    public function setApprove(?bool $approve = null)
    {
        $this->approved = $approve;
        $this->resetPage();
    }

    public function selectReview($id)
    {
        $this->selectedReview = $this->getModel()->find($id);
        $this->dispatch('open-modal', ['modal' => '#modalDeleteReview']);
    }

    public function bulkApprove()
    {
        $this->getModel()->withoutTimestamps(function () {
            $this->getModel()->query()
                ->whereIn('id', array_keys($this->selectedIds))
                ->update([
                    'is_approved' => 1,
                ]);
        });

        $this->selectedIds = [];
    }

    public function bulkDisapprove()
    {
        $this->getModel()->withoutTimestamps(function () {
            $this->getModel()->query()
                ->whereIn('id', array_keys($this->selectedIds))
                ->update([
                    'is_approved' => 0,
                ]);
        });

        $this->selectedIds = [];
    }

    public function deleteReview()
    {
        $this->selectedReview->delete();
    }

    public function render()
    {
        $reviews = $this->getModel()->query()
            ->with('author')
            ->when(!is_null($this->approved), function ($query) {
                if ($this->approved) {
                    $query->where('is_approved', 1);
                } else {
                    $query->where('is_approved', 0);
                }
            })
            ->when(!empty($this->search), function ($query) {
                return $query->where(function ($query) {
                    return $query
                        ->where('body', 'like', '%'.$this->search.'%');
                })->orWhereHas('author', function ($query) {
                    $query->where('username', 'like', $this->search.'%')
                        ->orWhere('last_name', 'like', $this->search.'%')
                        ->orWhere('username', 'like', $this->search.'%')
                        ->orWhere('email', 'like', $this->search.'%');
                });
            })
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.admin.reviews-list', compact('reviews'));
    }
}
