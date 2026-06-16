<div class="lesson-progress">
    @error('error')
    <div class="text-danger text-center mb-2">{{$message}}</div>
    @enderror
    <div class="lesson-progress__heading">
        <div class="lesson-progress__label">{{$currentQuestionIndex}}
            of {{$lesson->questions->count()}} {{__('pages.questions.questions')}}</div>
    </div>
    <div class="lesson-progress__inner">

        {{-- Lesson Navigation --}}
        <nav class="lesson-progress__nav">

            {{-- Previous Lesson --}}
            <div class="lesson-progress__nav-prev">
                <a href="#" wire:click.prevent="previousQuestion()"
                   class="lesson-progress__nav-btn lesson-progress__nav-btn--prev btn btn-outline-secondary btn-lg btn-icon">
                    <svg role="img" stroke="currentColor">
                        <use xlink:href="/images/icons.svg#chevron-left-outline"></use>
                    </svg>
                </a>
            </div>
            {{-- Previous Lesson / End --}}

            {{-- Progress --}}
            <div class="lesson-progress__nav-progress-wrapper">
                <div class="lesson-progress__nav-progress">
                    @foreach($questions as $question)
                        <a href="#" wire:click.prevent="changeQuestion({{$question->id}})"
                           class="lesson-progress__nav-progress-item lesson-progress__nav-progress-item--{{$questionStatus($question)}}"
                           title="{{$question->title}}" data-bs-toggle="tooltip" data-bs-placement="top"></a>
                    @endforeach
                </div>
            </div>
            {{-- Progress / End --}}

            {{-- Next & Skip Lesson --}}
            <div class="lesson-progress__nav-next">
                <a href="#" wire:click.prevent="skipQuestion()"
                   class="lesson-progress__nav-btn lesson-progress__nav-btn--skip btn btn-lg btn-outline-secondary">{{__('pages.questions.skip')}}</a>
                <a href="#" wire:click.prevent="nextQuestion()"
                   class="lesson-progress__nav-btn lesson-progress__nav-btn--next btn btn-lg btn-primary">
                    {{__('pages.questions.next')}}
                    <svg role="img" stroke="currentColor">
                        <use xlink:href="/images/icons.svg#chevron-right-outline"></use>
                    </svg>
                </a>
            </div>
            {{-- Next & Skip Lesson / End --}}

        </nav>
        {{-- Lesson Navigation / End --}}
    </div>
</div>
