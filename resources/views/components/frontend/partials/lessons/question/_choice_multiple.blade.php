<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="lesson-title">
            <h1 class="lesson-title__heading">{{$question->question}}</h1>
            <div class="lesson-title__desc">{{__('Choose appropriate options')}}</div>
        </div>
    </div>
</div>

<!-- Lesson Multiple Choice -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        @foreach($question->answer as $i => $variant)
            <div class="d-flex flex-column gap-3 mb-3">
                <label class="form-checkbox-card">
                    <input type="checkbox" wire:model.live="answers.{{$i}}" value="{{$i}}" id="option-{{$i}}">
                    <span class="form-checkbox-card__decor"></span>
                    <span class="form-checkbox-card__content">
						<span class="form-checkbox-card__body">
							<span class="form-checkbox-card__title">{{$variant['text']}}</span>
						</span>
					</span>
                </label>
            </div>
        @endforeach
    </div>
</div>
<!-- Lesson Multiple Choice / End -->
