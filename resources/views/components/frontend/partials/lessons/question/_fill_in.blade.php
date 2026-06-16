<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="lesson-title">
            @if($question->type === \App\Models\Question::TYPE_FILL_IN_ADVANCE)
                <h1 class="lesson-title__heading">{{$question->title}}</h1>
                <div class="lesson-title__desc">
                    {{__('Fill out the missed gaps')}}
                </div>
            @else
                <h1 class="lesson-title__heading">{{$question->question}}</h1>
                <div class="lesson-title__desc">
                    {{__('Type your answer in the field below')}}
                </div>
            @endif
        </div>
    </div>
</div>

@if($question->type === \App\Models\Question::TYPE_FILL_IN_ADVANCE)
    <div class="row justify-content-center mb-6">
        <div class="col-lg-6">
            <div class="lesson-fill-in-advanced-code">
                {!! $currentQuestion->details !!}
            </div>
        </div>
    </div>

    <!-- Lesson - Fill-in: Advanced -->
    <div class="row justify-content-center">
        <div class="col-md-10 col-xl-8">
            <div class="lesson-fill-in-advanced-text">
                {!! $formattedQuestion !!}
            </div>
        </div>
    </div>
    <!-- Lesson - Fill-in: Advanced / End -->
@elseif($question->type === \App\Models\Question::TYPE_FILL_IN_SHORT)
    <!-- Lesson - Fill-in: Short -->
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-4">
            <div>
                <input class="form-control form-control--alt"
                       wire:model.live.debounce.500ms="answers.0"
                       type="text" id="eval-fill-in-short" placeholder="{{__('Enter your answer...')}}">
            </div>
        </div>
    </div>
    <!-- Lesson - Fill-in: Short / End -->
@elseif($question->type === \App\Models\Question::TYPE_FILL_IN_LONG)
    <!-- Lesson - Fill-in: Short -->
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-4">
            <div>
				<textarea wire:model.live.debounce.500ms="answers.0"
                          class="form-control form-control--alt" id="eval-fill-in-long" rows="10"
                          placeholder="{{__('Enter your answer...')}}"
                ></textarea>
            </div>
        </div>
    </div>
    <!-- Lesson - Fill-in: Short / End -->
@endif
