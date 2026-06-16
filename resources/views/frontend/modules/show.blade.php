@extends('layouts.default')

@section('content')
    {{-- Module header--}}
    <div class="module-title effect-duotone effect-duotone--base">
        <div class="module-title__container container">
            <div class="row gy-6 justify-content-between">
                <div class="col-lg-7 col-xl-6">
                    <div class="module-title__content">
                        <div class="module-title__heading d-flex flex-column gap-3">
                            <div class="d-flex gap-2">
                                @if($module->category)
                                    <span class="badge badge--lg border border-1 m-0">{{$module->category->name}}</span>
                                @endif
                                <span class="badge badge--lg border border-1 m-0">{{$module->level->name}}</span>
                            </div>
                            <h1 class="module-title__heading mb-0">{{$module->title}}</h1>
                        </div>

                        <div class="module-title__excerpt">
                            {{$module->short_description}}
                        </div>

                        <div class="module-title__cta d-flex align-items-baseline">
                            <div class="d-flex flex-column flex-sm-row align-items-baseline gap-3 gap-sm-4">
                                <a class="btn btn-accent btn-lg m-0"
                                   @if(auth()->user())
                                       href="{{route('modules.start', $module->slug)}}"
                                   @else
                                       data-bs-toggle="modal"
                                   data-bs-target="#modalSignIn"
                                    @endif
                                >

                                    @if( ! $moduleProgress)
                                        {{__('pages.modules.start')}}
                                    @else
                                        {{__('pages.modules.continue')}}
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Module card info --}}
                <div class="col-lg-4 col-xl-4 position-relative">
                    <div class="module-title__info">
                        <figure class="module-title__info-figure">
                            <img src="{{$module->bigPicture}}" alt="{{$module->title}}"/>
                        </figure>
                        <div class="module-title__info-content">
                            @auth()
                                <div>
                                    <div class="progress-title progress-title--lg d-flex justify-content-between">
                                        <div>{{$moduleProgress?->completed_lessons ?? 0}} {{__('pages.modules.of')}} {{$module->lessons()->count()}}  {{__('pages.modules.lessons')}}</div>
                                        <div>{{$moduleProgress?->progress ?? 0}} %</div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-valuenow="{{$moduleProgress?->progress}}" aria-valuemin="0"
                                         aria-valuemax="100">
                                        <div class="progress-bar" style="width: {{$moduleProgress?->progress}}%"></div>
                                    </div>
                                </div>
                            @endauth
                            <div>
                                <h5 class="mb-4">{{__('pages.modules.information')}}</h5>
                                <dl class="module-title__info-list">
                                    <dt>{{__('pages.modules.category')}}</dt>
                                    <dd>{{__($module->category->name)}}</dd>
                                    <dt>{{__('pages.modules.difficulty')}}</dt>
                                    <dd>{{__($module->level->name)}}</dd>
                                    <dt>{{__('pages.modules.content')}}</dt>
                                    <dd>{{$module->lessons->count()}} {{__('pages.modules.lessons')}}</dd>
                                    <dt>{{__('pages.modules.duration')}}</dt>
                                    <dd>{{$module->durationForHumans}}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Module card info / End --}}
            </div>
        </div>
        <div class="effect-duotone__layer">
            <div class="effect-duotone__layer-inner"></div>
        </div>
        <div class="effect-duotone__overlay"></div>
        <div class="effect-duotone__dots"></div>
    </div>
    {{-- Module header / End--}}

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="module-single">

                            <div class="module-single__description prose pe-lg-3">
                                {{$module->full_description}}
                            </div>

                            <div class="module-single__lessons">
                                <h4 class="mb-4">{{__('pages.modules.lessons')}}</h4>
                                <livewire:frontend.modules.module-lessons :module="$module"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@if(session()->has('error'))
    @push('js')
        <script>
            window.onload = () => {
                Livewire.dispatch('alert', {
                    data: {
                        'type': 'danger',
                        'message': "{{ session()->get('error') }}",
                        'title': 'OOOPS! SOMETHING IS BROKEN.'
                    }
                })
            }
        </script>
    @endpush
@endif
