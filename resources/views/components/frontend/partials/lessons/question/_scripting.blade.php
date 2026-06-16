<div>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="lesson-title">
                <h1 class="lesson-title__heading">{{$question->question}}</h1>
                <div class="lesson-title__desc">{{__('Write a custom function')}}</div>
            </div>
        </div>
    </div>

    <!-- Lesson - Fill-in: Advanced -->
    <div class="row">
        <div class="col-xl-5">
            <div class="prose d-flex flex-column gap-4 pe-xl-3">
                {!! $question->details !!}
            </div>
        </div>
        <div class="col-xl-7">
            <!-- Code Form -->
            <form wire:ignore action="#" wire:submit.prevent="saveQuestionAnswers" class="card card--base mb-6">
                <div class="card-header">
                    <h6 class="card-header__heading">Code</h6>
                </div>
                <div class="card-body" id="editor-container">

                </div>
                <div class="card-footer py-4 text-end">
                    <button type="submit" class="btn btn-lg btn-accent">Submit for Review</button>
                </div>
            </form>
            <!-- Code Form / End -->
        </div>
    </div>
    <!-- Lesson - Fill-in: Advanced / End -->
</div>
