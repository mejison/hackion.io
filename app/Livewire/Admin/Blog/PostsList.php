<?php

namespace App\Livewire\Admin\Blog;

use App\Models\BlogPost;
use Livewire\Component;
use Livewire\WithPagination;

class PostsList extends Component
{
    use WithPagination;

    public $active;

    public $selectedIds = [];

    public $selectAll;

    public $selectedModel;

    public $searchTerm;

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $ids = BlogPost::query()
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
        BlogPost::query()
            ->whereIn('id', array_keys($this->selectedIds))
            ->update(['active' => true]);
        $this->selectedIds = [];
    }

    public function bulkDeactivate()
    {
        BlogPost::query()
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
        $this->selectedModel = BlogPost::find($id);
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function render()
    {
        $blogPosts = BlogPost::query()
            ->with([
                'category' => function ($query) {
                    return $query->select('id', 'name');
                },
            ])
            ->when(!is_null($this->active), function ($query) {
                return $query->where('active', $this->active);
            })
            ->when(!empty($this->searchTerm), function ($query) {
                return $query->where(function ($query) {
                    return $query
                        ->where('title', 'like', $this->searchTerm.'%')
                        ->orWhereHas('category', function ($query) {
                            return $query->where('name', 'like', $this->searchTerm.'%');
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.admin.blog.posts-list', compact('blogPosts'));
    }
}
