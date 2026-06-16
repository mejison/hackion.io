<div>
    {{-- Switch --}}
    <div class="d-flex justify-content-center mb-4">
        <ul class="radio-switch mb-5 radio-switch--lg radio-switch-vm">
            <li class="radio-switch__item">
                <input class="radio-switch__input sr-only" type="radio" name="radio-switch-name" id="radio-1"
                       wire:model.live="mode" value="standard" {{$mode == 'standard' ? 'checked' : ''}}>
                <label class="radio-switch__label" for="radio-1">{{__('pages.laboratory.standard_mode')}}</label>
            </li>

            <li class="radio-switch__item">
                <input class="radio-switch__input sr-only" type="radio" name="radio-switch-name" id="radio-2"
                       value="guided"
                       wire:model.live="mode" {{$mode == 'guided' ? 'checked' : ''}}>
                <label class="radio-switch__label" for="radio-2">{{__('pages.laboratory.guided_mode')}}</label>
                <div aria-hidden="true" class="radio-switch__marker"></div>
            </li>
        </ul>
    </div>
    {{-- Switch / End --}}

    {{-- Card header (Join machine / Target IP --}}
    <div class="card card--base card--base-primary">
        <div class="card-header card-header--hgroup">
            @if(!$instance)
                <button @if(auth()->user())  wire:loading.attr="disabled" wire:click.prevent="create"
                        @else data-bs-toggle="modal" data-bs-target="#modalSignIn" @endif
                        class="btn btn-accent btn-md d-flex justify-content-between">
                    <img src="{{asset('images/loader-white.svg')}}" style="height: 14px" wire:target="create"
                         wire:loading>
                    {{__('pages.laboratory.join_machine')}}
                </button>
                @error('createError')
                <div class="text-danger text-sm">{{$message}}</div>
                @enderror

            @else
                <div class="card-header__hgroup">
                    <div class="card-header__subheading">{{__('Target IP Address')}}</div>
                    <h3 class="card-header__heading text-accent">{{$instance->ip_address}}</h3>
                </div>
                <div class="card-header__actions d-flex align-items-center gap-2">
                    <button type="button" wire:click.prevent="stop" wire:target="stop, refresh"
                            wire:loading.attr="disabled"
                            class="btn btn-outline-secondary btn-lg btn-icon btn-icon-stroke-2 mb-0 btn-icon-stroke-danger">
                        <svg role="img">
                            <use xlink:href="/images/icons.svg#stop"></use>
                        </svg>
                    </button>
                    <button type="button" wire:click.prevent="refresh" wire:target="stop, refresh"
                            wire:loading.attr="disabled"
                            class="btn btn-outline-secondary btn-lg btn-icon btn-icon-stroke-2 mb-0">
                        <svg role="img">
                            <use xlink:href="/images/icons.svg#refresh"></use>
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        <div class="card-body prose">
            @if($mode == 'standard')
                <div class="vm-solution-standard">
                    {{-- VM Solution (Active) --}}
                    {{-- VM Solution Timeline --}}
                    <div class="vm-solution-timeline">
                        <div
                            class="vm-solution-timeline__item {{ auth()->user() && $instance ? 'vm-solution-timeline__item--active' : '' }}">
                            <div class="vm-solution-timeline__item-header">
                                <h6 class="vm-solution-timeline__item-heading">
                                    {{__('pages.laboratory.submit_user_flag')}}

                                    @if($instance && $instance->user_flag_solved)
                                        <span class="text-sm text-success">({{__('pages.laboratory.resolved')}})</span>
                                    @endif
                                </h6>
                                @if( ! auth()->user() || ! $instance)
                                    <div class="vm-solution-timeline__item-icon">
                                        <svg role="img">
                                            <use xlink:href="/images/icons.svg#lock"></use>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            @if($instance)
                                <div class="vm-solution-timeline__item-body">
                                    <form action="#" class="row g-3" wire:submit.prevent="submitUserFlag">
                                        <div class="col-12 col-md-9 col-lg-10">
                                            <input type="text" wire:model="userFlag" class="form-control"
                                                   id="input-flag" placeholder="32 hex characters">
                                            @error('userFlag')
                                            <span class="text-sm text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-3 col-lg-2">
                                            <button type="submit"
                                                    class="btn btn-outline-secondary btn-lg mb-0 w-100">
                                                {{__('pages.laboratory.submit')}}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <div
                            class="vm-solution-timeline__item {{ auth()->user() && $instance ? 'vm-solution-timeline__item--active' : '' }}">
                            <div class="vm-solution-timeline__item-header">
                                <h6 class="vm-solution-timeline__item-heading">
                                    {{__('pages.laboratory.submit_root_flag')}}
                                    @if($instance && $instance->root_flag_solved)
                                        <span class="text-sm text-success">({{__('pages.laboratory.resolved')}})</span>
                                    @endif
                                </h6>
                                @if( ! auth()->user() || ! $instance)
                                    <div class="vm-solution-timeline__item-icon">
                                        <svg role="img">
                                            <use xlink:href="/images/icons.svg#lock"></use>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            @if($instance)
                                <div class="vm-solution-timeline__item-body">
                                    <form action="#" class="row g-3" wire:submit.prevent="submitRootFlag">
                                        <div class="col-12 col-md-9 col-lg-10">
                                            <input type="text" wire:model="rootFlag" class="form-control"
                                                   id="input-flag" placeholder="32 hex characters">
                                            @error('rootFlag')
                                            <span class="text-sm text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-3 col-lg-2">
                                            <button type="submit"
                                                    class="btn btn-outline-secondary btn-lg mb-0 w-100">
                                                {{__('pages.laboratory.submit')}}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                    {{-- VM Solution Timeline / End --}}

                </div>
                {{-- VM Solution (Active) / End --}}
            @else
                <div class="vm-solution-guided">
                    {{-- VM Solution (Active - Guided) --}}
                    {{-- VM Solution Timeline --}}
                    <div class="vm-solution-timeline">
                        @foreach($questions as $i => $question)
                            @if($isLocked($question, $i) || ( ! auth()->user() || ! $instance))
                                <div class="vm-solution-timeline__item">
                                    <div class="vm-solution-timeline__item-header">
                                        <h6 class="vm-solution-timeline__item-heading">{{__('pages.laboratory.task')}} {{$i + 1}}</h6>
                                        <div class="vm-solution-timeline__item-icon">
                                            <svg role="img">
                                                <use xlink:href="/images/icons.svg#lock"></use>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            @elseif($isAnswered($question, $i))
                                <div class="vm-solution-timeline__item">
                                    <div class="vm-solution-timeline__item-header">
                                        <h6 class="vm-solution-timeline__item-heading">{{__('pages.laboratory.task')}} {{$i + 1}}</h6>
                                        <div class="vm-solution-timeline__item-icon">
                                            <svg role="img">
                                                <use xlink:href="/images/icons.svg#check"></use>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="vm-solution-timeline__item vm-solution-timeline__item--active">
                                    <div class="vm-solution-timeline__item-header">
                                        <h6 class="vm-solution-timeline__item-heading">{{__('pages.laboratory.task')}} {{$i + 1}}</h6>
                                    </div>
                                    @if($instance)
                                        <div class="vm-solution-timeline__item-body">
                                            <div class="vm-solution-timeline__item-question">
                                                {{$question->question}}
                                            </div>
                                            <form action="#" class="row g-3"
                                                  wire:submit.prevent="answerTask({{$question->id}})">
                                                <div class="col-12 col-md-9 col-lg-10">
                                                    <input type="text" wire:model="answer" class="form-control"
                                                           id="input-flag" placeholder="32 hex characters">
                                                    @error('answer')
                                                    <span class="text-sm text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-2">
                                                    <button type="submit"
                                                            class="btn btn-outline-secondary btn-lg mb-0 w-100">
                                                        {{__('Submit')}}
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                    {{-- VM Solution Timeline / End --}}
                    {{-- VM Solution (Active) - Guided / End --}}
                </div>
            @endif
        </div>
    </div>
</div>

