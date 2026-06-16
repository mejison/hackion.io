<div class="row gy-5">
    {{-- Sidebar --}}
    <div class="col-lg-4 col-xl-3 col-xxl-3">
        <div class="d-flex flex-column gap-4">
            {{-- Widget: Categories --}}
            <div class="card card--base ">
                <div class="card-body">
                    <ul class="category-list list-unstyled">
                        <li class="category-list__item {{ ! $selectedCategory ? 'active' : '' }}">
                            <a href="#" wire:click.prevent="setCategory(null)">{{ __('pages.list.all_content') }}</a>
                        </li>
                        @foreach($categories as $category)
                            <li class="category-list__item {{ $category->id === $selectedCategory ? 'active' : '' }}">
                                <a href="#" wire:click.prevent="setCategory({{$category->id}})">{{$category->name}}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            {{-- Widget: Categories / End --}}
            {{-- Widget: Checkboxes --}}
            <div class="card card--base ">
                <div class="card-header">
                    <h6 class="card-header__heading">{{__('pages.list.level')}}</h6>
                </div>
                <div class="card-body">
                    <div class="checkbox-options-list d-flex flex-column gap-4">
                        @foreach($levels as $level)
                            <div class="checkbox-options-list__item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="{{$level->id}}"
                                           id="level-{{$level->id}}" wire:model.live="selectedLevels">
                                    <label class="form-check-label" for="level-{{$level->id}}">
                                        {{__($level->name)}}
                                    </label>
                                </div>
                                <div class="checkbox-options-list__item-count">{{$level->modules_count}}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            {{-- Widget: Checkboxes / End --}}
            @auth
                {{-- Widget: Checkboxes --}}
                <div class="card card--base ">
                    <div class="card-header">
                        <h6 class="card-header__heading">{{__('pages.list.status')}}</h6>
                    </div>
                    <div class="card-body">
                        <div class="checkbox-options-list d-flex flex-column gap-4">
                            <div class="checkbox-options-list__item">
                                <div class="form-check">
                                    <input class="form-check-input" wire:model.live="selectedStatus" type="radio"
                                           value="all"
                                           id="status-all">
                                    <label class="form-check-label" for="status-all">
                                        {{__('pages.list.all')}}
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox-options-list__item">
                                <div class="form-check">
                                    <input class="form-check-input" wire:model.live="selectedStatus" type="radio"
                                           value="unfinished"
                                           id="status-unfinished">
                                    <label class="form-check-label" for="status-unfinished">
                                        {{__('pages.list.unfinished')}}
                                    </label>
                                </div>
                                <div class="checkbox-options-list__item-count">{{$unfinishedCount}}</div>
                            </div>
                            <div class="checkbox-options-list__item">
                                <div class="form-check">
                                    <input class="form-check-input" wire:model.live="selectedStatus" type="radio"
                                           value="in_progress"
                                           id="status-doing">
                                    <label class="form-check-label" for="status-doing">
                                        {{__('pages.list.in_progress')}}
                                    </label>
                                </div>
                                <div class="checkbox-options-list__item-count">{{$inProgressCount}}</div>
                            </div>
                            <div class="checkbox-options-list__item">
                                <div class="form-check">
                                    <input class="form-check-input" wire:model.live="selectedStatus" type="radio"
                                           value="completed"
                                           id="status-completed">
                                    <label class="form-check-label" for="status-completed">
                                        {{__('pages.list.completed')}}
                                    </label>
                                </div>
                                <div class="checkbox-options-list__item-count">{{$completedCount}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
    {{-- Sidebar / End --}}

    {{-- Content --}}
    <div class="col-lg-8 col-xl-9 col-xxl-9">

        {{-- Filter --}}
        <div class="card card--base mb-4">
            <div class="card-header">
                <h6 class="card-header__heading flex-grow-1">{{__('pages.available_content')}}</h6>
                <x-frontend.sort-by/>
            </div>
        </div>
        {{-- Filter / End --}}

        <x-frontend.modules.list :modules="$modules" :completed-modules="$completedModules"/>
    </div>
    {{-- Content / End --}}
</div>
