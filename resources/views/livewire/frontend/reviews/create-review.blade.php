<div>
    <form action="#" wire:submit.prevent="createReview">
        <div class="mb-3">
            <div class="rating rating-dynamic js-rating" data-animation="on">
                <label class="form-label" for="rating1">{{__('pages.reviews.your_rating')}}</label>

                <div class="rating__select">
                    <select wire:model="rating" id="rating1">
                        <option value="1">1 out of 5</option>
                        <option value="2">2 out of 5</option>
                        <option value="3">3 out of 5</option>
                        <option value="4">4 out of 5</option>
                        <option value="5">5 out of 5</option>
                    </select>
                </div>

                <div class="rating__control rating__control--is-hidden js-rating__control">
                    <svg width="20" height="20" viewBox="0 0 20 20">
                        <path
                            d="M8.97595 2.7761C9.29878 1.7413 10.7009 1.7413 11.0227 2.7761L12.1741 6.47485C12.2445 6.70011 12.3812 6.89639 12.5648 7.03562C12.7485 7.17486 12.9695 7.24993 13.1964 7.2501H16.9219C17.9647 7.2501 18.3973 8.64332 17.5547 9.28374L14.5416 11.5691C14.3576 11.7084 14.2206 11.905 14.1502 12.1307C14.0799 12.3563 14.0797 12.5995 14.1499 12.8252L15.3013 16.5239C15.6241 17.5587 14.4888 18.4205 13.6441 17.7801L10.631 15.4948C10.4472 15.3555 10.2259 15.2804 9.99879 15.2804C9.77167 15.2804 9.55037 15.3555 9.36657 15.4948L6.35347 17.7801C5.5098 18.4205 4.37558 17.5587 4.69734 16.5239L5.84877 12.8252C5.91891 12.5995 5.91878 12.3563 5.84842 12.1307C5.77805 11.905 5.64105 11.7084 5.45707 11.5691L2.44504 9.28487C1.60245 8.64444 2.03612 7.25123 3.0778 7.25123H6.80221C7.02932 7.25129 7.25062 7.17633 7.43445 7.03708C7.61827 6.89782 7.75518 6.70142 7.82559 6.47597L8.97702 2.77722L8.97595 2.7761Z"
                            fill="currentColor"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="mb-5">
            <label for="VmReviewTextarea" class="form-label">{{__('pages.reviews.your_review')}}</label>
            <textarea class="form-control" id="VmReviewTextarea" rows="10" wire:model="body" required></textarea>
        </div>
        <div class="mb-4">
            <button type="submit" class="btn btn-accent btn-lg mb-0 w-100">
                {{ $review_id ? __('pages.reviews.edit') : __('pages.reviews.post')  }} {{__('pages.reviews.review')}}
            </button>
        </div>
    </form>
</div>

@script
<script>
    const modal = $('#modalCourseReview')
    const [ratingElement] = document.getElementsByClassName('js-rating')

    $wire.on('updated-form', ([{rating}]) => {
        setTimeout(() => {
            if (rating) {
                new Rating(ratingElement);
                $('.js-rating__item')[rating - 1].click()
                modal.modal('show');
            }
        });
    });

    $wire.on('open', () => {
        setTimeout(renderRating)
    });

    function renderRating() {
        new Rating(ratingElement);
        modal.modal('show');
    }
</script>
@endscript
