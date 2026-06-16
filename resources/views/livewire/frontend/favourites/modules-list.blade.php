<div class="mb-6">
    <div class="card card--base mb-4">
        <div class="card-header">
            <h6 class="card-header__heading flex-grow-1">{{__('pages.favorites.modules_you_like')}}</h6>
            <a href="{{route('modules.index')}}"
               class="btn btn-outline-secondary mb-0">{{__('pages.favorites.view_all_modules')}}</a>
        </div>
    </div>
    {{-- Modules List --}}
    <div class="row gy-4 mb-6">
        @forelse($modules as $module)
            <div class="col-xl-6">
                <x-frontend.modules.list-item :module="$module" :completed="in_array($module->id, $completedModules)"/>
            </div>
        @empty
            <p>{{__('pages.favorites.no_content')}}</p>
        @endforelse
    </div>
    {{-- Modules List / End --}}
</div>
