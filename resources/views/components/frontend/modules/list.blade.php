<div>
    <div class="row gy-4 mb-6">
        @foreach($modules as $module)
            <div class="col-xl-6">
                {{-- Module --}}
                <x-frontend.modules.list-item :module="$module" :completed="in_array($module->id, $completedModules)"/>
                {{-- Module / End --}}
            </div>
        @endforeach
    </div>
    {{ $modules->links('vendor.livewire.bootstrap') }}
</div>
