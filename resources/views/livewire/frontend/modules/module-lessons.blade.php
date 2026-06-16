<div class="accordion accordion--stacked" id="module-lessons">
    @foreach($sections as $i => $section)
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button {{$i > 0 && $section->id !== $currentSection ? 'collapsed' : ''}}"
                        type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapse-lesson-section-{{$section->id}}"
                        {!! ($section->id == $currentSection || (!$currentSection && $i == 0)) ? 'aria-expanded="true"' : ''!!}
                        aria-controls="collapse-lesson-section-1">
                    <div class="accordion-button__heading">
                        <span class="h5 accordion-button__title">{{$section->title}}</span>
                        <span class="accordion-button__desc">{{$section->short_description}}</span>
                    </div>

                    <ul class="accordion-button__info list-unstyled">
                        <li class="accordion-button__info-item">
                            <svg role="img">
                                <use xlink:href="/images/icons.svg#collection-outline"></use>
                            </svg>
                            <span
                                class="accordion-button__info-item-label">{{$section->activeLessons->count()}} {{__('pages.modules.lessons')}}</span>
                        </li>
                        <li class="accordion-button__info-item">
                            <svg role="img">
                                <use xlink:href="/images/icons.svg#clock-outline"></use>
                            </svg>
                            <span
                                class="accordion-button__info-item-label">{{$section->durationInHours}} {{__('pages.modules.hours')}}</span>
                        </li>
                    </ul>
                </button>
            </h2>
            <div id="collapse-lesson-section-{{$section->id}}"
                 class="accordion-collapse collapse {{$i === 0 ? 'show' : ''}}" data-bs-parent="#module-lessons">
                <div class="accordion-body">
                    <ul class="lessons-list">
                        @foreach($section->activeLessons as $k => $lesson)
                            <li class="lessons-list__item">
                                <a
                                    class="lessons-list__link"
                                    @if(auth()->user() || $lesson->is_preview)
                                        href="{{route('lessons.show', $lesson->slug)}}"
                                    @else
                                        data-bs-toggle="modal"
                                    data-bs-target="#modalSignIn"
                                    @endif
                                >
                                    @if(auth()->user() && auth()->user()->lessonCompleted($lesson))
                                        <svg role="img" class="lessons-list__item-icon" stroke="currentColor">
                                            <use xlink:href="/images/icons.svg#check"></use>
                                        </svg>
                                    @else
                                        @if($lesson->isVideo())
                                            <svg role="img" class="lessons-list__item-icon" stroke="currentColor">
                                                <use xlink:href="/images/icons.svg#camera-outline"></use>
                                            </svg>
                                        @elseif($lesson->isText())
                                            <svg role="img" class="lessons-list__item-icon" stroke="currentColor">
                                                <use xlink:href="/images/icons.svg#file-outline"></use>
                                            </svg>
                                        @elseif($lesson->isQuiz())
                                            <svg role="img" class="lessons-list__item-icon" stroke="currentColor">
                                                <use xlink:href="/images/icons.svg#lightbulb-outline"></use>
                                            </svg>
                                        @endif
                                    @endif
                                    <div class="lessons-list__item-title">{{$lesson->title}}</div>
                                    <div class="lessons-list__item-info">
                                        @if($lesson->is_preview)
                                            <span class="badge border border-accent border-1 m-0">Preview</span>
                                        @endif
                                        <span class="lessons-list__item-meta">
                                            @if($lesson->isQuiz())
                                                {{$lesson->questions()->count()}} {{__('pages.modules.questions')}}
                                            @else
                                                {{date('H:i', $lesson->duration_minutes * 60)}}
                                            @endif
										</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endforeach
</div>
