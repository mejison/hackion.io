@php
    $btnType = $btnType ?? 'icon';
@endphp

@if($btnType === 'text')
    <a href="#" data-type="text" class="btn {{$active ? 'btn-danger': 'btn-outline-secondary'}} btn-lg m-0"
       data-active-text="{{__('pages.add_to_favorites')}}" data-default-text="{{__('pages.remove_from_favorites')}}"
       data-parent="{{get_class($parent)}}" data-id="{{$parent->id}}" data-favourite
       data-active-class="{{$btnDefaultClass}}">
        {{$active ? __('pages.remove_from_favorites'): __('pages.add_to_favorites')}}
    </a>
@else
    <a data-parent="{{get_class($parent)}}" data-id="{{$parent->id}}" data-favourite
       data-active-class="{{$btnDefaultClass}}"
       class="{{ $btnClasses }} {{$active ? 'btn-danger': $btnDefaultClass}}">
        <svg role="img" stroke="currentColor">
            <use xlink:href="/images/icons.svg#heart-outline"></use>
        </svg>
    </a>
@endif
