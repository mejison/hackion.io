<?php

namespace App\Livewire\Frontend\Reviews;

use Aeq\LargestRemainder\Math\LargestRemainder;
use App\Contracts\Reviewable;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ReviewsList extends Component
{
    use WithoutUrlPagination, WithPagination;

    public Reviewable $parent;

    protected $listeners = [
        'reviewCreated' => 'refresh',
    ];

    public function rendered()
    {
        $this->dispatch('rendered');
    }

    public function render()
    {
        $reviews = $this->parent->reviews()
            ->forList()
            ->paginate(6);

        $this->parent->reCalculateRatingAndVotes();

        $groupedReviews = $this->parent->groupedReviews();

        $averageRating = $this->parent->rating;
        $votes = $this->parent->votes;

        $groupedReviews = $groupedReviews->map(function ($ratingVotes, $rating) use ($votes) {
            return round(100 * $ratingVotes / ($votes ?: 1), 2);
        });

        $lr = new LargestRemainder($groupedReviews->toArray());
        $groupedReviews = $lr->round();

        return view('livewire.frontend.reviews.reviews-list', compact(
            'reviews',
            'groupedReviews',
            'averageRating',
            'votes',
        ));
    }
}
