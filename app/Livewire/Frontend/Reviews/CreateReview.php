<?php

namespace App\Livewire\Frontend\Reviews;

use App\Contracts\Reviewable;
use Livewire\Attributes\On;
use Livewire\Component;

class CreateReview extends Component
{
    public Reviewable $parent;

    public $rating = 5;

    public $body;

    public $review_id;

    #[On('edit-review')]
    public function editReview($review_id = null)
    {
        $review = $this->parent->reviews()->find($review_id);
        $this->review_id = $review_id;

        $this->rating = $review->rating;
        $this->body = $review->body;

        $this->dispatch('updated-form', $this);
    }

    #[On('open-form')]
    public function openForm()
    {
        $this->resetForm();
        $this->dispatch('open');
    }

    public function resetForm()
    {
        $this->rating = 5;
        $this->body = '';
        $this->review_id = null;
    }

    public function createReview()
    {
        if (!$this->parent->reviews()->where('user_id', auth()->id())->count()) {
            $review = $this->parent->reviews()->create([
                'rating' => $this->rating,
                'body' => $this->body,
                'user_id' => auth()->id(),
            ]);

            $this->dispatch('reviewCreated', [$review]);
            $this->resetForm();

            return;
        }

        if ($this->review_id) {
            $review = $this->parent->reviews()->find($this->review_id);
            $review->rating = $this->rating;
            $review->body = $this->body;
            $review->save();

            $this->dispatch('reviewCreated', [$review]);
            $this->resetForm();

            return;
        }

        $this->dispatch('alert',
            ['type' => 'danger', 'title' => __('Oops!'), 'message' => __('messages.review_has_already_been_left')]);

        $this->dispatch('reviewCreated', []);
        $this->resetForm();
    }

    public function render()
    {
        return view('livewire.frontend.reviews.create-review');
    }
}
