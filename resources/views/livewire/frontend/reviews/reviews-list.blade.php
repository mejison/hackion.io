<div>
    <section id="reviews" class="mt-5">
        <div class="row gy-8 justify-content-between">
            <div class="col-lg-4">
                <div>
                    <h3 class="mb-3">{{__('pages.reviews.title')}}</h3>

                    <div class="mb-4">
                        <div class="rating-static rating-static--lg">
                            <x-frontend.partials.rating :rating="$averageRating" :votes="$votes"/>
                        </div>
                    </div>

                    {{-- Rating grid --}}
                    <div class="stars-grid mb-6">
                        @foreach($groupedReviews as $rating => $ratingVotes)
                            <div class="stars-grid__item">
                                <div class="stars-grid__item-number">
                                    {{$rating}}
                                    <svg role="img" fill="currentColor">
                                        <use xlink:href="/images/icons.svg#star"></use>
                                    </svg>
                                </div>
                                <div class="stars-grid__item-progress">
                                    <div class="progress progress--sm" role="progressbar"
                                         aria-label="Number of stars" aria-valuenow="{{$ratingVotes}}" aria-valuemin="0"
                                         aria-valuemax="100">
                                        <div class="progress-bar bg-accent" style="width: {{$ratingVotes}}%"></div>
                                    </div>
                                </div>
                                <div class="stars-grid__item-value">{{$ratingVotes}}%</div>
                            </div>
                        @endforeach
                    </div>
                    {{-- Rating grid / End  --}}

                    {{-- Block: Share your Thoughts --}}
                    {{-- Block: Share your Thoughts --}}
                    <div class="card">
                        <div class="card-body prose">
                            <h6>{{__('pages.reviews.share_thoughts')}}</h6>
                            <p>{{__('pages.reviews.share_description')}}</p>
                            @guest()
                                <button type="button" class="btn btn-outline-secondary btn-lg mb-0"
                                        data-bs-toggle="modal" data-bs-target="#modalSignIn">
                                    {{__('pages.reviews.write_review')}}
                                </button>
                            @else
                                <button type="button" class="btn btn-outline-secondary btn-lg mb-0"
                                        wire:click="$dispatch('open-form')">{{__('pages.reviews.write_review')}}
                                </button>
                            @endguest
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-lg-7">

                {{-- Reviews --}}
                <div class="reviews">
                    @foreach($reviews as $review)
                        <div class="review">
                            <div class="review__header">
                                <figure class="review__avatar">
                                    <x-frontend.partials.user-avatar :user="$review->author"/>
                                </figure>
                                <div class="review__title">
                                    <div class="review__name">{{$review->author->name}}</div>
                                    <div class="rating-static rating-static--md">
                                        <x-frontend.partials.rating :rating="$review->rating" :hideRatingValue="true"/>
                                        <span class="edited-label">
                                            {{ $review->created_at != $review->updated_at ? "(" . __("pages.reviews.edited") . ")" : ''}}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="review__content">
                                {{$review->body}}
                                @if(auth()->id() == $review->user_id)
                                    <a href="#"
                                       wire:click.prevent="$dispatch('edit-review', {'review_id': '{{ $review->id }}'})">&nbsp;
                                        <svg width="15" fill="#0fe3ab" height="15" xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 512 512">
                                            <path
                                                d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>

                        </div>
                    @endforeach

                    {{ $reviews->links('vendor.livewire.bootstrap', ['scrollTo' => '#reviews']) }}
                </div>
                {{-- Reviews / End --}}
            </div>
        </div>
    </section>
</div>

@script
<script>
    $wire.on('rendered', () => {
        setTimeout(initHexagon)
    });
</script>
@endscript
