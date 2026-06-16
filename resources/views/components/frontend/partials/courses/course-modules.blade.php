@foreach($modulesByLevel as $levelId => $modules)
    <section id="{{str()->slug($modules[0]->level_name)}}">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h3 class="mb-0">{{$modules[0]->level_name}}
                ({{ $completedModuleByLevel[$levelId] ?? 0 }}/{{ $modules->count() }})</h3>
            @if ($modules->count() > 3)
                <div class="swiper-nav">
                    {{-- Navigation --}}
                    <div
                        class="swiper-nav__btn swiper-nav__btn--prev js-modules-{{str()->slug($modules[0]->level_name)}}-prev">
                        <svg role="img" stroke="currentColor" class="page-icon">
                            <use xlink:href="/images/icons.svg#chevron-left-outline"></use>
                        </svg>
                    </div>
                    <div
                        class="swiper-nav__btn swiper-nav__btn--next js-modules-{{str()->slug($modules[0]->level_name)}}-next">
                        <svg role="img" stroke="currentColor" class="page-icon">
                            <use xlink:href="/images/icons.svg#chevron-right-outline"></use>
                        </svg>
                    </div>
                    {{-- Navigation / End --}}
                </div>
            @endif
        </div>
        {{-- Slider main container --}}
        <div id="swiper-modules-{{str()->slug($modules[0]->level_name)}}"
             class="swiper">
            {{-- Additional required wrapper --}}
            <div class="swiper-wrapper">
                @foreach($modules as $module)
                    <div class="swiper-slide">
                        {{-- Module --}}
                        <x-frontend.modules.list-item :module="$module"
                                                      :completed="in_array($module->id, $completedModules)"/>
                        {{-- Module / End --}}
                    </div>
                @endforeach
            </div>
        </div>
        {{-- Slider main container / End --}}

    </section>
@endforeach
