<div class="mb-6">
    <div class="card card--base mb-4">
        <div class="card-header">
            <h6 class="card-header__heading flex-grow-1">{{__('pages.favorites.virtual_machines_you_like')}}</h6>
            <a href="{{route('laboratories.index')}}"
               class="btn btn-outline-secondary mb-0">{{__('pages.favorites.view_all_virtual_machines')}}</a>
        </div>
    </div>
    {{-- VM List --}}
    <div class="d-flex flex-column gap-4 mb-6">
        @forelse ($laboratories as $laboratory)
            <x-frontend.laboratories.list-item :laboratory="$laboratory"
                                               :completed="in_array($laboratory->id, $completedLaboratories)"/>
        @empty
            <p>{{__('pages.favorites.no_content')}}</p>
        @endforelse
    </div>
    {{-- VM List / End --}}
</div>
