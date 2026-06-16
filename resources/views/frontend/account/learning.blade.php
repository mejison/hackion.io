@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.learning.title')"
                                    :breadcrumbs="[['text' => __('pages.learning.title')]]"
                                    :orientation="'horizontal'"/>
    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row gy-6">

                    <x-frontend.partials.account.sidebar/>

                    {{-- Content --}}
                    <div class="col-lg-9 d-flex flex-column gap-4">

                        {{-- Courses --}}
                        <div class="mb-6">
                            <div class="card card--base">
                                <div class="card-header">
                                    <h6 class="card-header__heading flex-grow-1">{{ __('pages.courses.title') }}</h6>
                                    <a href="{{ route('courses.index') }}"
                                       class="btn btn-outline-secondary mb-0">{{ __('pages.favorites.view_all_courses') }}</a>
                                </div>
                                <div class="card-body">

                                    <div class="courses-list">
                                        @foreach($coursesProgress as $progress)
                                            {{-- Course (sm) --}}
                                            <article class="course course--block-sm">
                                                <figure class="course__figure align-self-start">
                                                    <img src="{{$progress->course->thumbPicture}}"
                                                         alt="{{$progress->course->title}}"/>
                                                    @if($progress->progress == 100)
                                                        <span class="course__badge">
                                                            <svg role="img" fill="currentColor">
                                                                <use xlink:href="/images/icons.svg#check"></use>
                                                            </svg>
                                                        </span>
                                                    @endif
                                                </figure>
                                                <div class="course__content">
                                                    <div class="row gy-3">
                                                        <div class="col-12 col-lg-6 col-xxl-5">
                                                            <div class="course__heading">
                                                                <h4 class="course__title h6">
                                                                    <a href="{{ route('courses.show', $progress->course->slug) }}">{{ $progress->course->title }}</a>
                                                                </h4>
                                                                <ul class="course__meta list-unstyled">
                                                                    <li>{{ $progress->course?->category?->name }}</li>
                                                                    <li>{{ $progress->course?->level?->name }}</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-lg-6 col-xxl-4">
                                                            <div class="course__progress">
                                                                <div
                                                                    class="course__progress-label">{{ $progress->completed_modules }}
                                                                    /{{ $progress->modules_count }}</div>
                                                                <div class="progress progress--sm" role="progressbar"
                                                                     aria-label="Progress" aria-valuenow="100"
                                                                     aria-valuemin="0" aria-valuemax="100">
                                                                    <div class="progress-bar bg-accent"
                                                                         style="width: {{ $progress->progress }}%"></div>
                                                                </div>
                                                                <div
                                                                    class="course__progress-percentage">{{ $progress->progress }}
                                                                    %
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-xxl-3">
                                                            <ul class="course__info list-unstyled">
                                                                {{-- <li class="course__info-item">
                                                                    <svg role="img">
                                                                        <use xlink:href="/images/icons.svg#clock-outline"></use>
                                                                    </svg>
                                                                    <span class="course__info-item-label">20</span>
                                                                </li> --}}
                                                                <li class="course__info-item">
                                                                    <svg role="img">
                                                                        <use
                                                                            xlink:href="/images/icons.svg#collection-outline"></use>
                                                                    </svg>
                                                                    <span
                                                                        class="course__info-item-label">{{$progress->modules_count}}</span>
                                                                </li>
                                                                <li class="course__info-item">
                                                                    <svg role="img">
                                                                        <use
                                                                            xlink:href="/images/icons.svg#sparkles-outline"></use>
                                                                    </svg>
                                                                    <span
                                                                        class="course__info-item-label">+{{$progress->course->points}}</span>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </article>
                                            {{-- Course (sm) / End --}}
                                        @endforeach

                                        @if( ! $coursesProgress->count())
                                            <p class="mt-3">{{ __('pages.learning.dont_have_any_progress') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Courses / End --}}

                        {{-- Modules --}}
                        <div class="mb-6">
                            <div class="card card--base">
                                <div class="card-header">
                                    <h6 class="card-header__heading flex-grow-1">{{ __('pages.modules.title') }}</h6>
                                    <a href="{{ route('modules.index') }}"
                                       class="btn btn-outline-secondary mb-0">{{ __('pages.favorites.view_all_modules') }}</a>
                                </div>
                                <div class="card-body">
                                    <div class="modules">
                                        @foreach($modulesProgress as $categoryId => $category)
                                            <h6 class="modules__title">{{ $categories[$categoryId]?->name }}</h6>
                                            <div class="modules__list row gy-4">
                                                @foreach($category as $progress)
                                                    <div class="col-xl-6">
                                                        <!-- Module (sm) -->
                                                        <article class="module module--block-sm">
                                                            <figure class="module__figure">
                                                                <img src="{{$progress->module->thumbPicture}}"
                                                                     alt="{{$progress->module->title}}">
                                                            </figure>
                                                            <div class="module__content">
                                                                <div class="module__body">
                                                                    <h4 class="module__title h6">
                                                                        <a href="{{ route('modules.show', $progress->module->slug) }}">{{ $progress->module->title }}</a>
                                                                    </h4>
                                                                </div>
                                                                <div class="module__progress">
                                                                    <div
                                                                        class="module__progress-label">{{ $progress->completed_lessons }}
                                                                        / {{ $progress->lessons_count }}</div>
                                                                    <svg viewBox="-1 -1 34 34"
                                                                         xmlns="http://www.w3.org/2000/svg"
                                                                         class="module__progress-bar"
                                                                         style="transform: rotate(-90deg)">
                                                                        <circle class="circle-bar-placeholder" cx="16"
                                                                                cy="16" r="15.9155"></circle>
                                                                        <circle stroke-width="3" stroke="#0fe3ab"
                                                                                cx="16" cy="16" r="15.9155"
                                                                                stroke-dasharray="100 100"
                                                                                stroke-dashoffset="{{ 100 - (($progress->progress / 100) * 100) }}"
                                                                                stroke-linecap="round"></circle>

                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </article>
                                                        <!-- Module (sm) / End -->
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach

                                        @if( ! $modulesProgress->count())
                                            <span>{{ __('pages.learning.dont_have_any_progress') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Modules / End --}}

                        {{-- Virtual Machines --}}
                        {{-- <div>
                            <div class="card card--base">
                                <div class="card-header">
                                    <h6 class="card-header__heading flex-grow-1">{{ __('pages.learning.virtual_machines') }}</h6>
                                    <a href="vm-list.html" class="btn btn-outline-secondary mb-0">{{ __('pages.favorites.view_all_virtual_machines') }}</a>
                                </div>
                                <div class="card-body">

                                    <div class="vms">
                                            <h6 class="vms__title">Linux Operating System</h6>
                                            <div class="vms__list row gy-4">
                                                    <div class="col-lg-6 col-xl-4">
                                                        <!-- VM (sm) -->
                                                        <article class="vm vm--card-sm">
                                                            <div class="vm__header">
                                                                <figure class="vm__figure">
                                                                    <img src="/images/samples/logo-1-md.png" alt="Linux Virtual Machines for Developers">
                                                                </figure>
                                                                <h4 class="vm__title">
                                                                    <a href="vm-single">Linux Virtual Machines for Developers</a>
                                                                </h4>
                                                            </div>
                                                            <div class="vm__content">
                                                                <div class="vm__info">
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Last changed</div>
                                                                        <div class="vm__info-value vm__info-value--highlight">August 1, 2023</div>
                                                                    </div>
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Progress</div>
                                                                        <div class="vm__info-value">
                                                                            <div class="vm__progress">
                                                                                <div class="vm__progress-label">2 / 16</div>
                                                                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="vm__progress-bar">
                                                                                    <circle class="circle-bar-placeholder" cx="12" cy="12" r="10"></circle>
                                                                                    <circle class="circle-bar-fill" cx="12" cy="12" r="10" stroke-dashoffset="54.25"></circle>
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                        <!-- VM (sm) / End -->
                                                    </div>
                                                    <div class="col-lg-6 col-xl-4">
                                                        <!-- VM (sm) -->
                                                        <article class="vm vm--card-sm">
                                                            <div class="vm__header">
                                                                <figure class="vm__figure">
                                                                    <img src="/images/samples/logo-2-md.png" alt="AZure Virtual Machines for Developers">
                                                                </figure>
                                                                <h4 class="vm__title">
                                                                    <a href="vm-single">AZure Virtual Machines for Developers</a>
                                                                </h4>
                                                            </div>
                                                            <div class="vm__content">
                                                                <div class="vm__info">
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Last changed</div>
                                                                        <div class="vm__info-value vm__info-value--highlight">July 26, 2023</div>
                                                                    </div>
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Progress</div>
                                                                        <div class="vm__info-value">
                                                                            <div class="vm__progress">
                                                                                <div class="vm__progress-label">10 / 16</div>
                                                                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="vm__progress-bar">
                                                                                    <circle class="circle-bar-placeholder" cx="12" cy="12" r="10"></circle>
                                                                                    <circle class="circle-bar-fill" cx="12" cy="12" r="10" stroke-dashoffset="38.75"></circle>
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                        <!-- VM (sm) / End -->
                                                    </div>
                                                    <div class="col-lg-6 col-xl-4">
                                                        <!-- VM (sm) -->
                                                        <article class="vm vm--card-sm">
                                                            <div class="vm__header">
                                                                <figure class="vm__figure">
                                                                    <img src="/images/samples/logo-3-md.png" alt="Matrix-Breakout: 2 Morpheus">
                                                                </figure>
                                                                <h4 class="vm__title">
                                                                    <a href="vm-single">Matrix-Breakout: 2 Morpheus</a>
                                                                </h4>
                                                            </div>
                                                            <div class="vm__content">
                                                                <div class="vm__info">
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Last changed</div>
                                                                        <div class="vm__info-value vm__info-value--highlight">June 2, 2023</div>
                                                                    </div>
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Progress</div>
                                                                        <div class="vm__info-value">
                                                                            <div class="vm__progress">
                                                                                <div class="vm__progress-label">8 / 16</div>
                                                                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="vm__progress-bar">
                                                                                    <circle class="circle-bar-placeholder" cx="12" cy="12" r="10"></circle>
                                                                                    <circle class="circle-bar-fill" cx="12" cy="12" r="10" stroke-dashoffset="31"></circle>
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                        <!-- VM (sm) / End -->
                                                    </div>
                                            </div>
                                            <h6 class="vms__title">Preparation for LPIC-1 Certification</h6>
                                            <div class="vms__list row gy-4">
                                                    <div class="col-lg-6 col-xl-4">
                                                        <!-- VM (sm) -->
                                                        <article class="vm vm--card-sm">
                                                            <div class="vm__header">
                                                                <figure class="vm__figure">
                                                                    <img src="/images/samples/logo-4-md.png" alt="Linux Virtual Machines for Developers">
                                                                </figure>
                                                                <h4 class="vm__title">
                                                                    <a href="vm-single">Linux Virtual Machines for Developers</a>
                                                                </h4>
                                                            </div>
                                                            <div class="vm__content">
                                                                <div class="vm__info">
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Last changed</div>
                                                                        <div class="vm__info-value vm__info-value--highlight">January 21, 2023</div>
                                                                    </div>
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Progress</div>
                                                                        <div class="vm__info-value">
                                                                            <div class="vm__progress">
                                                                                <div class="vm__progress-label">6 / 16</div>
                                                                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="vm__progress-bar">
                                                                                    <circle class="circle-bar-placeholder" cx="12" cy="12" r="10"></circle>
                                                                                    <circle class="circle-bar-fill" cx="12" cy="12" r="10" stroke-dashoffset="38.75"></circle>
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                        <!-- VM (sm) / End -->
                                                    </div>
                                                    <div class="col-lg-6 col-xl-4">
                                                        <!-- VM (sm) -->
                                                        <article class="vm vm--card-sm">
                                                            <div class="vm__header">
                                                                <figure class="vm__figure">
                                                                    <img src="/images/samples/logo-1-md.png" alt="AZure Virtual Machines for Developers">
                                                                </figure>
                                                                <h4 class="vm__title">
                                                                    <a href="vm-single">AZure Virtual Machines for Developers</a>
                                                                </h4>
                                                            </div>
                                                            <div class="vm__content">
                                                                <div class="vm__info">
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Last changed</div>
                                                                        <div class="vm__info-value vm__info-value--highlight">February 12, 2022</div>
                                                                    </div>
                                                                    <div class="vm__info-item">
                                                                        <div class="vm__info-label">Progress</div>
                                                                        <div class="vm__info-value">
                                                                            <div class="vm__progress">
                                                                                <div class="vm__progress-label">8 / 16</div>
                                                                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="vm__progress-bar">
                                                                                    <circle class="circle-bar-placeholder" cx="12" cy="12" r="10"></circle>
                                                                                    <circle class="circle-bar-fill" cx="12" cy="12" r="10" stroke-dashoffset="31"></circle>
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                        <!-- VM (sm) / End -->
                                                    </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        {{-- Virtual Machines / End --}}

                    </div>
                    {{-- Content / End --}}
                </div>
            </div>
        </div>
    </div>
@endsection
