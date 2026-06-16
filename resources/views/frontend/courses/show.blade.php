@extends('layouts.default')

@section('content')

    {{-- Course Title --}}
    <div class="course-title">
        <div class="course-title__container container">
            <div class="row gy-6 justify-content-between">
                <div class="col-lg-7 col-xl-6">
                    <div class="course-title__content">
                        <div class="course-title__heading d-flex flex-column gap-4">
                            <div class="d-flex gap-2">
                                @if($course->category)
                                    <span class="badge badge--lg border border-1 m-0">{{$course->category->name}}</span>
                                @endif
                                <span class="badge badge--lg border border-1 m-0">{{$course->level->name}}</span>
                            </div>
                            <h1 class="course-title__heading mb-0">{{$course->title}}</h1>
                        </div>

                        <div class="course-title__rating-wrapper">
                            <div class="rating-static rating-static--lg">
                                <x-frontend.partials.rating :rating="$course->rating" :votes="$course->votes"/>
                            </div>
                        </div>

                        <div class="course-title__excerpt">
                            {!! $course->short_description !!}
                        </div>

                        <div class="course-title__cta d-flex align-items-baseline">
                            <div class="d-flex flex-column flex-sm-row align-items-baseline gap-3 gap-sm-4">
                                <a
                                    @if(auth()->user())
                                        href="{{route('courses.start', $course->slug)}}"
                                    @else
                                        data-bs-toggle="modal"
                                    data-bs-target="#modalSignIn"
                                    @endif
                                    class="btn btn-accent btn-lg m-0"
                                >
                                    @if( ! $courseProgress)
                                        {{__('pages.course.start_course')}}
                                    @else
                                        {{__('pages.course.continue_course')}}
                                    @endif
                                </a>
                                @auth
                                    <x-frontend.favourite-button
                                        :active="$favorited"
                                        :btn-type="'text'"
                                        :btn-default-class="'btn-outline-secondary'"
                                        :btn-classes="'btn btn-lg btn-icon btn-icon-stroke-2 mb-0'"
                                        :parent="$course"
                                    />
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-flex">
                    {{-- Course Badge --}}
                    <figure class="course-title__figure">
                        <img src="{{$course->bigPicture}}" alt="{{$course->title}}"/>
                    </figure>
                    {{-- Course Badge / End --}}
                </div>
            </div>
        </div>

        {{-- Duotone Primary --}}
        <div class="course-title__primary-bg effect-duotone--base">
            {{-- Duotone Effect --}}
            <div class="effect-duotone__layer">
                <div class="effect-duotone__layer-inner"></div>
            </div>
            <div class="effect-duotone__overlay"></div>
            <div class="effect-duotone__dots"></div>
            {{-- Duotone Effect / End --}}
        </div>
        {{-- Duotone Primary / End --}}

        {{-- Duotone Secondary --}}
        <div class="course-title__secondary-bg effect-duotone--accent">
            {{-- Duotone Effect --}}
            <div class="effect-duotone__layer">
                <div class="effect-duotone__layer-inner"></div>
            </div>
            <div class="effect-duotone__overlay"></div>
            <div class="effect-duotone__dots"></div>
            {{-- Duotone Effect / End --}}
        </div>
        {{-- Duotone Secondary / End --}}
    </div>
    {{-- Course Title / End --}}



    <div class="flex flex-grow-1">

        {{-- Page Nav --}}
        <div class="page-nav">
            <div class="container">
                <nav class="page-nav__nav" id="page-nav">
                    <ul class="page-nav__list list-unstyled">
                        <li class="page-nav__item">
                            <a href="#about">{{__('pages.course.about')}}</a>
                        </li>
                        <li class="page-nav__item">
                            <a href="#features">{{__('pages.course.features')}}</a>
                        </li>

                        @if($modulesByLevel->keys()->contains(1))
                            <li class="page-nav__item">
                                <a href="#basico">{{__('pages.course.basic')}}</a>
                            </li>
                        @endif

                        @if($modulesByLevel->keys()->contains(2))
                            <li class="page-nav__item">
                                <a href="#intermedio">{{__('pages.course.intermediate')}}</a>
                            </li>
                        @endif

                        @if($modulesByLevel->keys()->contains(3))
                            <li class="page-nav__item">
                                <a href="#avanzado">{{__('pages.course.advanced')}}</a>
                            </li>
                        @endif


                        <li class="page-nav__item">
                            <a href="#reviews">{{__('pages.course.reviews')}}</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        {{-- Page Nav / End --}}

        <div class="content-wrapper">
            <div class="container">

                <div class="section-wrapper">
                    {{-- Section: About --}}
                    <section id="about">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="prose pe-lg-3">
                                    {!! $course->full_description !!}
                                </div>
                            </div>
                            <div class="col-lg-4">
                                {{-- Course Info --}}
                                <div class="course-info">
                                    <div class="course-info__content">
                                        @auth
                                            <div>
                                                <div
                                                    class="progress-title progress-title--lg d-flex justify-content-between">
                                                    <div>{{$courseProgress?->completed_modules ?? 0}} {{__('pages.course.of')}} {{$activeModulesCount}} {{__('pages.course.modules')}}</div>
                                                    <div>{{$courseProgress?->progress ?? 0}}%</div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Course progress"
                                                     aria-valuenow="{{$courseProgress?->progress}}" aria-valuemin="0"
                                                     aria-valuemax="100">
                                                    <div class="progress-bar"
                                                         style="width: {{$courseProgress?->progress}}%"></div>
                                                </div>
                                            </div>
                                        @endauth
                                        <div>
                                            <h5 class="mb-4">{{__('pages.course.information')}}</h5>
                                            <dl class="course-info__list">
                                                <dt>{{__('pages.course.category')}}</dt>
                                                <dd>{{$course->category->name}}</dd>
                                                <dt>{{__('pages.course.difficulty')}}</dt>
                                                <dd>{{$course->level->name}}</dd>
                                                <dt>{{__('pages.course.modules')}}</dt>
                                                <dd>{{$activeModulesCount}} {{__('pages.course.modules')}}</dd>
                                                <dt>{{__('pages.course.lessons')}}</dt>
                                                <dd>{{$activeLessonsCount}} {{__('pages.course.lessons')}}</dd>
                                                <dt>{{__('pages.course.duration')}}</dt>
                                                <dd>{{$duration}}</dd>
                                                <dt>{{__('pages.points')}}</dt>
                                                <dd>
                                                    <div class="d-inline-flex align-items-center gap-1">
                                                        <svg role="img">
                                                            <use xlink:href="/images/icons.svg#sparkles-outline"></use>
                                                        </svg>
                                                        <strong>+{{$course->points}}</strong>
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                                {{-- Course Info / End --}}
                            </div>
                        </div>
                    </section>
                    {{-- Section: About / End -}}

                    {{-- Section: Features --}}
                    <section id="features">
                        <div class="prose">
                            <h3>{{__('pages.course.why_you_should')}}</h3>
                            {{-- Features --}}
                            <div class="row gy-4">
                                @foreach($course->features as $feature)
                                    <div class="col-md-6 col-xl-4">
                                        <div class="card iconbox  iconbox--md ">
                                            <div class="card-body iconbox__body">
                                                <div class="iconbox__icon">
                                                    <svg role="img" stroke="currentColor">
                                                        <use xlink:href="/images/icons.svg#shield-check-outline"></use>
                                                    </svg>
                                                </div>
                                                <div class="iconbox__content">
                                                    <h4 class="iconbox__title">{{$feature->name}}</h4>
                                                    <div class="iconbox__desc">{{$feature->description}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        {{-- Features / End --}}
                    </section>
                    {{-- Section: Features / End --}}

                    {{-- Section: Basic Modules --}}
                    <x-frontend.partials.courses.course-modules :modules-by-level="$modulesByLevel"
                                                                :completed-modules="$completedModules"/>
                    {{-- Section: Basic Modules / End --}}

                    {{-- Section: Reviews --}}
                    <livewire:frontend.reviews.reviews-list :parent="$course"/>
                    {{-- Section: Reviews / End --}}
                </div>
            </div>
        </div>

        {{-- Modal: Course Review --}}
        <x-frontend.partials.reviews.create-review :parent="$course"/>
        {{-- Modal: Course Review / End --}}
    </div>
@endsection
