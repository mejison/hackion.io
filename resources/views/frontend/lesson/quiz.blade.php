@extends('layouts.lesson')

@section('content')

    {{-- Header (Lesson) --}}
    <header id="header-lesson" class="header-lesson">
        <div class="container d-flex h-100">
            <div class="header-lesson__inner">
                <div class="header-lesson__col-brand">
                    <a class="header-lesson__brand" href="/">{{config('app.name')}}</a>
                </div>
                <div class="header-lesson__col-title">
                    <div class="header-lesson__title">{{$lesson->title}}</div>
                </div>
                <div class="header-lesson__col-btns">
                    <div class="header-lesson__btns">

                        {{-- Countdown: Time --}}
                        <div class="countdown">
                            <canvas id="countdown-canvas" class="countdown__canvas"></canvas>
                            <div id="countdown-time" class="countdown__time">00:00</div>
                        </div>
                        {{-- Countdown: Time / End --}}

                        {{-- Save & Exit --}}
                        <a href="javascript:;"
                           onclick="Livewire.dispatch('save-and-exit', [window.lesson.secondsRemaining]);"
                           class="btn btn-lg btn-outline-accent header-lesson__btn">
                            <span
                                class="header-lesson__btn-text d-none d-md-block">{{__('pages.questions.save_exit')}}</span>
                            <svg role="img" stroke="currentColor" class="header-lesson__btn-icon d-block d-md-none">
                                <use xlink:href="/images/icons.svg#arrow-right-on-rectangle"></use>
                            </svg>
                        </a>
                        {{-- Save & Exit / End --}}
                    </div>
                </div>
            </div>
        </div>
    </header>
    {{-- Header (Lesson) / End --}}

    <div id="prism-container" style="display: none">
        <textarea class="prism-live language-c" id="code-editor" rows="20"></textarea>
    </div>

    <livewire:frontend.lessons.lesson-questions :lesson="$lesson"/>
    <script>
        window.lesson = @json(['id' => $lesson, 'duration' => $lesson->secondsDuration(auth()->user())]);
    </script>
@endsection
