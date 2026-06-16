<div>
    <h5 class="title">
        {{!$model?'Add':'Edit'}} Question
    </h5>
    <form wire:submit.prevent="saveQuestion">
        <div class="form-group mb-1">
            <label class="form-label mb-0" for="name">Name</label>
            <div class="form-control-wrap">
                <input type="text" wire:model="name" class="form-control" id="name" placeholder="e.g. Web Development">
            </div>
            @error('name')
            <span class="text-danger text-sm">{{$message}}</span>
            @enderror
        </div>

        <div class="form-group mb-1">
            <label class="form-label mb-0" for="question">Question</label>
            <div class="form-control-wrap">
                <textarea class="form-control" id="question" wire:model.live.debounce.500ms="question"></textarea>
            </div>
            @error('question')
            <span class="text-danger text-sm">{{$message}}</span>
            @enderror
            @if($type === \App\Models\Question::TYPE_FILL_IN_ADVANCE)
                <p class="text-sm text-gray">Example: The permission to assign in octal will be _input_0_, so that the
                    owner can _input_1_
                    and _input_2_, the groups can _input_3_ and others can both _input_4_ and _input_5_ the file.</p>
            @endif
        </div>

        <div class="form-group mb-1">
            <label class="form-label mb-0" for="details">Details</label>
            <div class="form-control-wrap">
                <textarea class="form-control" id="details" wire:model="description"></textarea>
            </div>
            @error('description')
            <span class="text-danger text-sm">{{$message}}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label mb-0" for="type">Type</label>
            <div class="form-control-wrap">
                <select wire:model.live="type" id="type" class="form-control">
                    <option value="">Select Type</option>
                    @foreach($types as $typeCode => $label)
                        <option value="{{$typeCode}}">{{$label}}</option>
                    @endforeach
                </select>
                @error('type')
                <span class="text-danger text-sm">{{$message}}</span>
                @enderror
            </div>
        </div>

        @if($type === \App\Models\Question::TYPE_FILL_IN_SHORT || $type === \App\Models\Question::TYPE_FILL_IN_ADVANCE)
            <h5 class="card-title mt-4">Possible correct answers:</h5>
            @foreach($answers as $i => $answer)
                <div class="row g-4 mb-3 pb-3" style="border-bottom: 1px solid #ccc;">
                    <div class="col-lg-8">
                        <div class="form-group">
                            <label class="form-label">Answer</label>
                            <div class="form-control-wrap">
                                <input type="text" class="form-control" wire:model.live="answers.{{$i}}">
                            </div>
                        </div>
                    </div>

                    @if($type !== \App\Models\Question::TYPE_FILL_IN_ADVANCE)
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="" class="form-label">&nbsp;</label>
                                <div class="form-control-wrap">
                                    <button type="button" wire:click.prevent="removeAnswer({{$i}})"
                                            class="btn btn-lg px-3 btn-danger"><em class="ni ni-trash"></em></button>
                                    <button type="button" wire:click.prevent="addAnswer"
                                            class="btn btn-lg px-3 btn-primary"><em class="ni ni-plus"></em></button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif

        @if($type === \App\Models\Question::TYPE_FILL_IN_LONG)
            <h5 class="card-title mt-4">Possible correct answers:</h5>
            @foreach($answers as $i => $answer)
                <div class="row g-4 mb-3 pb-3" style="border-bottom: 1px solid #ccc;">
                    <div class="col-lg-8">
                        <div class="form-group">
                            <label class="form-label">Answer</label>
                            <div class="form-control-wrap">
                                <textarea class="form-control" wire:model.live="answers.{{$i}}"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">&nbsp;</label>
                            <div class="form-control-wrap">
                                <button type="button" wire:click.prevent="removeAnswer({{$i}})"
                                        class="btn btn-lg px-3 btn-danger"><em class="ni ni-trash"></em></button>
                                <button type="button" wire:click.prevent="addAnswer"
                                        class="btn btn-lg px-3 btn-primary"><em class="ni ni-plus"></em></button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        @if($type === \App\Models\Question::TYPE_CHOICE_MULTIPLE)
            <h5 class="card-title mt-4">Variants:</h5>
            @foreach($answers as $i => $answer)
                <div class="row g-4 mb-3 pb-3" style="border-bottom: 1px solid #ccc;">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="form-label">Answer</label>
                            <div class="form-control-wrap">
                                <input type="text" class="form-control"
                                       wire:model.live.debounce.500ms="answers.{{$i}}.text">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-1">
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <button type="button" wire:click.prevent="removeAnswer({{$i}})"
                                        class="btn btn-lg px-3 btn-danger"><em class="ni ni-trash"></em></button>
                                <button type="button" wire:click.prevent="addAnswer"
                                        class="btn btn-lg px-3 btn-primary"><em class="ni ni-plus"></em></button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-1">
                        <div class="form-group" style="position: relative; top: 2px;">
                            <div class="form-control-wrap">
                                <div class="custom-control custom-control-lg custom-checkbox">
                                    <input type="checkbox" wire:model.live="answers.{{$i}}.correct"
                                           class="custom-control-input" id="customCheck{{$i}}">
                                    <label class="custom-control-label" for="customCheck{{$i}}">Correct</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        @if($type === \App\Models\Question::TYPE_DRAG_AND_DROP)
            <h5 class="card-title mt-4">Variants:</h5>
            @foreach($answers as $i => $answer)
                <div class="row g-4 mb-3 pb-3" style="border-bottom: 1px solid #ccc;">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Variant</label>
                            <div class="form-control-wrap">
                                <input type="text" class="form-control"
                                       wire:model.live.debounce.500ms="answers.{{$i}}.text">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Answer</label>
                            <div class="form-control-wrap">
                                <input type="text" class="form-control"
                                       wire:model.live.debounce.500ms="answers.{{$i}}.result">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-1">
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <button type="button" wire:click.prevent="removeAnswer({{$i}})"
                                        class="btn btn-lg px-3 btn-danger"><em class="ni ni-trash"></em></button>
                                <button type="button" wire:click.prevent="addAnswer"
                                        class="btn btn-lg px-3 btn-primary"><em class="ni ni-plus"></em></button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        @if($type === \App\Models\Question::TYPE_SCRIPTING)
            <h5 class="card-title mt-4">Answer details:</h5>
            <div class="row g-4 mb-3 pb-3" style="border-bottom: 1px solid #ccc;">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label class="form-label">Stdin</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" wire:model.live.debounce.500ms="answers.0.text">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label class="form-label">Expected output</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" wire:model.live.debounce.500ms="answers.0.result">
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
