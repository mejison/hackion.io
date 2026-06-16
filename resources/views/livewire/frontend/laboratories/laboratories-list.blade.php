<div>
    {{-- Filter --}}
    <div class="card card--base mb-4">
        <div class="card-header">
            <h6 class="card-header__heading flex-grow-1">{{__('pages.laboratories.available_content', ['num' => $laboratories->count()])}}</h6>
            <form action="#" class="filter-list">
                <div class="filter-list__item">
                    <select wire:model.live="orderBy" class="form-select"
                            aria-label="{{ __('pages.laboratories.category_select') }}">
                        <option selected value="">{{__('pages.sort_by.title')}}</option>
                        <option value="title:asc">{{__('pages.sort_by.name_az')}}</option>
                        <option value="rating:desc">{{__('pages.sort_by.best_rated')}}</option>
                        <option value="difficulty:asc">{{__('pages.sort_by.level')}}</option>
                        <option value="points:desc">{{__('pages.sort_by.points_desc')}}</option>
                    </select>
                </div>
            </form>
        </div>
    </div>
    {{-- Filter / End --}}

    {{-- VM List --}}
    <div class="d-flex flex-column gap-4 mb-6">
        @foreach ($laboratories as $laboratory)
            <x-frontend.laboratories.list-item :laboratory="$laboratory"
                                               :completed="in_array($laboratory->id, $completedLaboratories)"/>
        @endforeach
    </div>
    {{-- VM List / End --}}

    {{ $laboratories->links('vendor.livewire.bootstrap') }}
</div>
