<?php

namespace App\Livewire\Frontend\Comments;

use Livewire\Component;

class CreateCommentReply extends Component
{
    public $parent;

    public $comment;

    public function cancel()
    {
        $this->dispatch('cancel-create-comment');
    }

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

        $this->dispatch('comment-created', [$this->parent]);
    }

    public function render()
    {
        return view('livewire.frontend.comments.create-comment-reply');
    }
}
