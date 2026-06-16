{{-- VM --}}
<article class="card card--base vm vm--block">
    <div class="card-body">
        <div class="vm__inner">
            <figure class="vm__figure">
                <img src="{{ $laboratory->thumbPicture }}" alt="{{ $laboratory->title }}"/>
                @if ($completed)
                    <span class="badge bg-primary">{{__('pages.solved')}}</span>
                @endif
            </figure>
            <div class="vm__content">
                <div class="vm__body">
                    <div class="vm__heading">
                        <div class="d-flex gap-2">
                            <span class="badge badge--lg border border-1 m-0">{{ $laboratory->category?->name }}</span>
                            <span class="badge badge--lg border border-1 m-0">{{ $laboratory->os }}</span>
                        </div>
                        <h3 class="vm__title">
                            <a href="{{ route('laboratories.show', $laboratory->slug) }}"
                               class="text-white">{{ $laboratory->title }}</a>
                        </h3>
                    </div>
                    <div class="rating-static rating-static--md">
                        <x-frontend.partials.rating :rating="$laboratory->rating" :votes="(int) $laboratory->votes" />
                    </div>
                    <div class="vm__excerpt">{{ $laboratory->short_description }}</div>
                </div>
                <div class="vm__cta">
                    <a href="{{ route('laboratories.show', $laboratory->slug) }}" class="btn btn-accent btn-lg mb-0">
                        {{__('pages.get_started')}}
                    </a>

                    @auth()
                        <x-frontend.favourite-button
                            :active="auth()->check() ? auth()->user()->favourited($laboratory) : null"
                            :btn-default-class="'btn-outline-secondary'"
                            :btn-classes="'btn btn-lg btn-icon btn-icon-stroke-2 mb-0'"
                            :parent="$laboratory"
                        />
                    @endauth
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <ul class="vm__info list-unstyled">
            <li class="vm__info-item">
                <svg role="img">
                    <use xlink:href="/images/icons.svg#sparkles-outline"></use>
                </svg>
                <span class="vm__info-item-label">{{ $laboratory->points }} {{__('pages.points')}}</span>
            </li>
            <li class="vm__info-item">
                <svg role="img">
                    <use xlink:href="/images/icons.svg#users-outline"></use>
                </svg>
                <span
                    class="vm__info-item-label">{{ $laboratory->resolutions ?? 0 }} {{__('pages.laboratory.resolutions')}}</span>
            </li>
        </ul>

        <div class="progress-bars ">
            <div class="progress-bars__value">{{__('pages.laboratory.difficulty')}}</div>
            <div class="progress-bars__holder">
                @for ($i = 1; $i <= 4; $i++)
                    <div
                        class="progress-bars__bar {{ $laboratory->difficulty >= $i ? $laboratory->difficultyClass : '' }}"></div>
                @endfor
            </div>
        </div>
    </div>
</article>
{{-- VM / End --}}
