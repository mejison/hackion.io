<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="alert" class="toast toast--alert toast--alert-{{ $type }} fade {{ $show ? 'show' : 'hide' }}">
        <div class="toast-body">
            <div class="d-flex align-items-start toast-body__inner-wrapper">
                <div class="toast__icon-wrapper flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                         stroke="currentColor" class="toast__icon">
                        @if ($type == 'success')
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                        @elseif ($type == 'danger')
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        @endif
                    </svg>
                </div>
                <div class="toast-body__inner flex-grow-1">
                    <h6>{{ $title }}</h6>
                    <p>{{ $message }}</p>
                </div>
            </div>
        </div>
        <button type="button" wire:click="$dispatch('close')" class="btn-close toast__close"></button>
    </div>

    @push('js')
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('alert', () => {
                    setTimeout(() => { // delay after opening
                        Livewire.dispatch('close')
                    }, {{ $timeout }});
                });
            });
        </script>
    @endpush
</div>
