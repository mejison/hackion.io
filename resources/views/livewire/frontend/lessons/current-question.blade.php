<div class="flex flex-grow-1">
    <div class="content-wrapper-lesson">
        <div class="container" wire:key="q-{{$currentQuestion->id}}">
            @if($currentQuestion->isFillIn())
                <x-frontend.partials.lessons.question._fill_in :question="$currentQuestion"/>
            @elseif($currentQuestion->type === \App\Models\Question::TYPE_CHOICE_MULTIPLE)
                <x-frontend.partials.lessons.question._choice_multiple :question="$currentQuestion"/>
            @elseif($currentQuestion->type === \App\Models\Question::TYPE_DRAG_AND_DROP)
                <x-frontend.partials.lessons.question._drag_n_drop :question="$currentQuestion"/>
            @elseif($currentQuestion->type === \App\Models\Question::TYPE_SCRIPTING)
                <x-frontend.partials.lessons.question._scripting :question="$currentQuestion"/>
            @endif
        </div>
    </div>
    @error('answers')
    @script
    <script>
        Livewire.dispatch('alert', {
            data: {
                'type': 'danger',
                'message': "{{$message}}",
                'title': 'OOOPS!'
            }
        });
    </script>
    @endscript
    @enderror
</div>
@error('answers')

@enderror
