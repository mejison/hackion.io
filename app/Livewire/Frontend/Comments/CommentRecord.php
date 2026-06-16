<?php

namespace App\Livewire\Frontend\Comments;

use Livewire\Component;

class CommentRecord extends Component
{
    public $comment;

    public $showReply;

    protected $listeners = [
        'cancel-create-comment' => 'hideReplyForm',
        'comment-created' => 'hideReplyForm',
    ];

    public function rendered()
    {
        $this->dispatch('rendered');
    }

    public function showReplyForm()
    {
        $this->showReply = true;
    }

    public function hideReplyForm()
    {
        $this->showReply = false;
    }

    public function render()
    {
        return view('livewire.frontend.comments.comment-record');
    }
}
