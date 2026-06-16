<?php

namespace App\Livewire\Frontend;

use App\Models\BlogPost;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class BlogPostsList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public $category;

    public function setCategory($category)
    {
        $this->category = $category ? (object) $category : null;
        $this->resetPage();
    }

    public function render()
    {
        $posts = BlogPost::query()
            ->active()
            ->when(!empty($this->category), function ($query) {
                return $query->where('category_id', $this->category->id);
            })
            ->with('category')
            ->where('featured', false)
            ->paginate();

        $categories = Category::query()->forBlog()->get();

        return view('livewire.frontend.blog-posts-list', compact('categories', 'posts'));
    }
}
