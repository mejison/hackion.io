<div class="modal fade" id="modalCourseReview" tabindex="-1" aria-labelledby="modalCourseReviewLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close create-review-close-btn" data-bs-dismiss="modal"
                    aria-label="{{__('pages.course.close')}}"></button>
            <div class="modal-header effect-duotone effect-duotone--accent">
                <h3 class="modal-title h2" id="modalCourseReviewLabel">{{__('pages.course.write_a_review')}}</h3>
                {{-- Duotone Effect --}}
                <div class="effect-duotone__layer">
                    <div class="effect-duotone__layer-inner"></div>
                </div>
                <div class="effect-duotone__overlay"></div>
                <div class="effect-duotone__dots"></div>
                {{-- Duotone Effect / End --}}
            </div>
            <div class="modal-body">
                <livewire:frontend.reviews.create-review :parent="$parent"/>
            </div>
        </div>
    </div>
</div>
