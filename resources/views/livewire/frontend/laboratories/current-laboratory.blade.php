<div>
    @if($instance)
        <a wire:loading.remove href="#" class="@if($view == 'mobile') nav-link @endif dropdown-toggle" role="button"
           data-bs-toggle="dropdown" aria-expanded="false">
            {{__('header.topbar.lab')}}:
            <span class="text-accent">{{$instance->ip_address}}</span>
        </a>

        <span style="padding-right: 20px;" @if($view == 'mobile') class="nav-link" @endif wire:loading>
			{{__('header.topbar.lab')}}:
            <img src="{{asset('images/loader-light.svg')}}"
                 style="height: 24px; position: absolute; right: -3px; margin-top: -4px;">
		</span>

        <ul class="dropdown-menu  @if($view == 'mobile') dropdown-menu-end @endif">
            <li><a class="dropdown-item" href="#" wire:click.prevent="addHour">{{__('header.topbar.add_hour')}}</a></li>
            <li><a class="dropdown-item" href="#" wire:click.prevent="stop">{{__('header.topbar.stop_lab')}}</a></li>
        </ul>
    @else
        @if($view == 'mobile')
            <a class="nav-link" href="#">
                {{__('header.topbar.lab')}}:<span class="text-accent">{{__('header.topbar.off')}}</span>
            </a>
        @else
            {{__('header.topbar.lab')}}: {{__('header.topbar.off')}}
        @endif
    @endif
</div>
