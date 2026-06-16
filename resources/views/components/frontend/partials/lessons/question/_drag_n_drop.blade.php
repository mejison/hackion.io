<div wire:ignore>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="lesson-title">
                <h1 class="lesson-title__heading">{{$question->question}}</h1>
                <div class="lesson-title__desc">{{__('Match options with drag & drop')}}</div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h6 class="mb-3 text-center">{{__('Available Options')}}</h6>
            <!-- Options -->
            <div class="draggable-options" id="draggable-options">
                @foreach($question->answer as $i => $variant)
                    <div id="holder-option-{{$i}}" class="draggable-options__holder">
                        @if(empty($answers))
                            <div id="option-{{$i}}" data-option="{{$i}}" class="draggable-options__option"
                                 draggable="true" ondragstart="onDragStart(event);"
                                 ondragend="onDragEnd(event);">{{$variant['result']}}</div>
                        @endif
                    </div>
                @endforeach
            </div>
            <!-- Options / End -->
        </div>
    </div>

    <div class="d-flex flex-column gap-4 mt-7" id="draggable-zones">
        @foreach($question->answer as $i => $variant)
            <div class="row justify-content-center">
                <div class="col-md-4 col-lg-4 col-xl-3">
                    <div class="draggable-label">
                        {{$variant['text']}}
                    </div>
                </div>
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div id="zone-{{$i}}" data-index="{{$i}}" class="draggable-zone" ondragover="onDragOver(event);"
                         ondragleave="onDragLeave(event);" ondrop="onDrop(event);">
                        @if(!empty($answers['a'.$variant['text']]))
                            <div id="option-{{$i}}" data-option="{{$i}}" class="draggable-options__option"
                                 draggable="true" ondragstart="onDragStart(event);" ondragend="onDragEnd(event);">
                                {{$answers['a'.$variant['text']]}}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@script
<script>
    dragAndDropAnswers = {};
</script>
@endscript
