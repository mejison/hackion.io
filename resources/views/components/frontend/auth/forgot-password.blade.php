<div class="modal fade" id="modalForgotPassword" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            <div class="modal-header effect-duotone effect-duotone--accent">
                <h3 class="modal-title h2">{{__('pages.reset_password.reset_password')}}</h3>
                <div class="effect-duotone__layer">
                    <div class="effect-duotone__layer-inner"></div>
                </div>
                <div class="effect-duotone__overlay"></div>
                <div class="effect-duotone__dots"></div>
            </div>
            <div class="modal-body">
                <form action="/forgot-password" method="POST" class="forgot-password-form">
                    @csrf
                    <div>
                        <label for="forgot-email" class="form-label">{{__('pages.reset_password.your_email')}}</label>
                        <input class="form-control" type="text" id="forgot-email" name="email"/>
                        <small class="text-danger" id="forgot-emailError"></small>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-accent btn-lg mb-0 w-100">
                            {{__('pages.reset_password.reset_password')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('js')
    <script>
        $('.forgot-password-form').on('submit', function () {
            $.ajax({
                url: $(this).prop('action'),
                type: 'post',
                dataType: 'json',
                data: $(this).serialize(),
                success: (response) => {
                    $('#modalForgotPassword').modal('hide');
                    Livewire.dispatch('alert', {
                        data: {
                            message: response.message,
                            type: 'success',
                            title: "{{ __('pages.reset_password.successfully') }}"
                        }
                    })
                },
                error: ({responseJSON: {errors}}) => {
                    displayErrors(errors, 'forgot-');
                },
            });

            return false;
        });
    </script>
@endpush
