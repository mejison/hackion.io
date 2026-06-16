@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="$lesson->title"
                                    :breadcrumbs="[['text' => __('pages.modules.title'), 'link' => route('modules.index')],
                                 ['text' => $lesson->module->title]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                @if(!empty($previousLesson) || !empty($nextLesson))
                    {{-- Prev/Next Navigation --}}
                    <nav class="prev-next-nav mb-4">
                        @if($previousLesson)
                            <a href="{{route('lessons.show', $previousLesson->slug)}}"
                               class="prev-next-nav__btn btn btn-outline-secondary">
                                <svg role="img" stroke="currentColor">
                                    <use xlink:href="/images/icons.svg#chevron-left-outline"></use>
                                </svg>
                                {{__('pages.lessons.previous')}}
                            </a>
                        @endif
                        @if($nextLesson && auth()->user())
                            <a href="{{route('lessons.show', $nextLesson->slug)}}"
                               class="prev-next-nav__btn btn btn-accent">
                                {{__('pages.lessons.next')}}
                                <svg role="img" stroke="currentColor">
                                    <use xlink:href="/images/icons.svg#chevron-right-outline"></use>
                                </svg>
                            </a>
                        @endif
                    </nav>
                    {{-- Prev/Next Navigation / End --}}
                @endif

                {{-- Video --}}
                @if($lesson->picture || $lesson->video_url)
                    <div class="video-box card card--base mb-6">
                        <div class="card-body">
                            @isset($lesson->video_url)
                                <div style="padding:56.25% 0 0 0;position:relative;">
                                    <iframe src="{{$lesson->video_url}}"
                                            style="position:absolute;top:0;left:0;width:100%;height:100%;"
                                            frameborder="0"
                                            allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            @else
                                @if($lesson->picture)
                                    <img src="{{ $lesson->thumbPicture }}" class="w-100 h-100" alt=""/>
                                @endif
                            @endisset
                        </div>
                    </div>
                @endif
                {{-- Video / End --}}

                <div class="row">
                    <div class="col">
                        <div class="d-flex flex-column gap-4">
                            {{-- Lesson Text --}}
                            @isset($lesson->description)
                                <div class="prose pe-4 pb-2">
                                    {!! $lesson->description !!}
                                </div>
                            @endisset
                            {{-- Lesson Text / End --}}

                            {{-- Comments --}}
                            <livewire:frontend.comments.comments-list :parent="$lesson"/>
                            {{-- Comments / End --}}

                            @auth
                                <livewire:frontend.comments.create-comment :parent="$lesson"/>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
