<?php

namespace App\Livewire\Frontend\Comments;

use App\Contracts\Commentable;
use Livewire\Component;

class CreateComment extends Component
{
    public Commentable $parent;

    public $comment;

    public $successMessage;

    public function createComment()
    {
        $this->validate([
            'comment' => 'required',
        ]);

        $this->parent->commentAsUser(
            auth()->user(),
            $this->comment
        );

        $this->comment = '';

        $this->successMessage = true;

        $this->dispatch('comment-created', [$this->parent]);
    }

    public function render()
    {
        return view('livewire.frontend.comments.create-comment');
    }
}
