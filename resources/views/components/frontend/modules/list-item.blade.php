<article class="module module--card h-100 ">
    <figure class="module__figure">
        <a href="{{route('modules.show', $module->slug)}}">
            <img src="{{$module->thumbPicture}}" alt="{{$module->name}}"/>
        </a>
        @if($completed)
            <span class="badge badge--lg bg-primary">{{__('pages.solved')}}</span>
        @endif
    </figure>
    <div class="module__content card card--base">
        <div class="card-body">
            <div class="module__header mb-3">
                <div class="d-flex gap-2">
                    <span class="badge border border-1 m-0">{{$module->category_name}}</span>
                    <span class="badge border border-1 m-0">{{$module->level_name}}</span>
                </div>
                <h4 class="module__title">
                    <a href="{{route('modules.show', $module->slug)}}">
                        {{$module->title}}
                    </a>
                </h4>
            </div>
            <div class="module__excerpt">
                {{$module->short_description}}
            </div>
        </div>
        <div class="module__footer card-footer">
            <ul class="module__info list-unstyled">
                <li class="module__info-item">
                    <svg role="img">
                        <use xlink:href="/images/icons.svg#collection-outline"></use>
                    </svg>
                    <span
                        class="module__info-item-label">{{$module->lessons_count}} {{__('pages.modules.lessons')}}</span>
                </li>
                <li class="module__info-item">
                    <svg role="img">
                        <use xlink:href="/images/icons.svg#clock-outline"></use>
                    </svg>
                    <span
                        class="module__info-item-label">{{$module->durationInHours}} {{__('pages.modules.hours')}}</span>
                </li>
            </ul>

            @auth()
                <x-frontend.favourite-button
                    :active="auth()->check() ? auth()->user()->favourited($module) : null"
                    :btn-default-class="'btn-secondary'"
                    :btn-classes="'btn btn-xs btn-icon btn-icon-stroke-1.5 mb-0'"
                    :parent="$module"
                />
            @endauth
        </div>
    </div>
</article>
