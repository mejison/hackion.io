<article class="card card--base course course--block">
    <div class="card-body">
        <div class="course__inner">
            <figure class="course__figure">
                <img src="{{$course->thumbPicture}}" alt="{{$course->title}}"/>
                @if(in_array($course->id, $completedCourses))
                    <span class="badge bg-primary">{{__('pages.solved')}}</span>
                @endif
            </figure>
            <div class="course__content">
                <div class="course__body">
                    <div class="course__heading">
                        <div class="d-flex gap-2">
                            <span class="badge border border-1 m-0">{{$course->category_name}}</span>
                            <span class="badge border border-1 m-0">{{$course->level_name}}</span>
                        </div>
                        <h4 class="course__title">
                            <a href="{{ route('courses.show', $course->slug) }}">{{$course->title}}</a>
                        </h4>
                    </div>
                    <div class="rating-static rating-static--md">
                        <x-frontend.partials.rating :rating="$course->rating"/>
                    </div>
                    <ul class="course__info list-unstyled">
                        <li class="course__info-item">
                            <svg role="img">
                                <use xlink:href="/images/icons.svg#collection-outline"></use>
                            </svg>
                            <span class="course__info-item-label">
                                {{$course->active_modules_count}} {{__('pages.course.modules')}}
                            </span>
                        </li>
                        <li class="course__info-item">
                            <svg role="img">
                                <use xlink:href="/images/icons.svg#sparkles-outline"></use>
                            </svg>
                            <span class="course__info-item-label">
                                +{{$course->points}} {{__('pages.px')}}
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="course__cta">
                    @auth()
                        <x-frontend.favourite-button
                            :active="auth()->check() ? auth()->user()->favourited($course) : null"
                            :btn-default-class="'btn-outline-secondary'"
                            :btn-classes="'btn btn-lg btn-icon btn-icon-stroke-2 mb-0'"
                            :parent="$course"
                        />
                    @endauth
                    <a href="{{route('courses.show', $course->slug)}}" class="btn btn-accent btn-lg mb-0">
                        {{__('pages.get_started')}}
                    </a>
                </div>

            </div>
        </div>
    </div>
</article>
