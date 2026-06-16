<?php

namespace App\Livewire\Frontend\Comments;

use App\Contracts\Commentable;
use Livewire\Component;

class CommentsList extends Component
{
    public Commentable $parent;

    public $commentsCount;

    public $comments;

    protected $listeners = ['comment-created' => 'commentCreated'];

    public $take = 3;

    public function seeMore()
    {
        $this->take += 3;
        $this->commentCreated();
    }

    public function mount()
    {
        $this->commentsCount = $this->parent->comments()->where('is_approved', 1)->count();
        $this->comments = $this->parent->comments()->where('is_approved', 1)->with('commentator')->orderBy('created_at',
            'desc')->take($this->take)->get();
    }

    public function commentCreated()
    {
        $this->commentsCount = $this->parent->comments()->where('is_approved', 1)->count();
        $this->comments = $this->parent->comments()->where('is_approved', 1)->orderBy('created_at',
            'desc')->take($this->take)->get();
    }

    public function rendered()
    {
        $this->dispatch('rendered');
    }

    public function render()
    {
        return view('livewire.frontend.comments.comments-list');
    }
}
