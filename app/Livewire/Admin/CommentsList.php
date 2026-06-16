<?php

namespace App\Livewire\Admin;

use App\Models\Comment;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class CommentsList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public $search;

    public $approved;

    public $selectAll;

    public $selectedComment;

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
            $ids = Comment::query()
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

    public function selectComment($id)
    {
        $this->selectedComment = Comment::find($id);
        $this->dispatch('open-modal', ['modal' => '#modalDeleteComment']);
    }

    public function bulkApprove()
    {
        Comment::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update([
                'is_approved' => 1,
            ]);
        $this->selectedIds = [];
    }

    public function bulkDisapprove()
    {
        Comment::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update([
                'is_approved' => 0,
            ]);
        $this->selectedIds = [];
    }

    public function deleteComment()
    {
        $this->selectedComment->delete();
    }

    public function render()
    {
        $comments = Comment::query()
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
                        ->where('comment', 'like', $this->search.'%');
                })->orWhereHas('author', function ($query) {
                    $query->where('username', 'like', $this->search.'%')
                        ->orWhere('last_name', 'like', $this->search.'%')
                        ->orWhere('username', 'like', $this->search.'%')
                        ->orWhere('email', 'like', $this->search.'%');
                });
            })
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.admin.comments-list', compact('comments'));
    }
}
