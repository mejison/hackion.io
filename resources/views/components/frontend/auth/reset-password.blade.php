<div class="modal fade" id="modalResetPassword" tabindex="-1">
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
                <form action="/reset-password" method="POST" class="reset-password-form">
                    @csrf
                    <input name="token" hidden value="{{ request()->route('token') }}"/>
                    <div>
                        <label for="reset-email" class="form-label">{{ __('pages.reset_password.your_email') }}</label>
                        <input class="form-control" readonly="readonly" placeholder="{{ request()->input('email') }}"
                               type="text"
                               id="reset-email" name="email" value="{{ request()->input('email') }}"/>
                        <small class="text-danger" id="reset-emailError"></small>
                    </div>
                    <div>
                        <label for="reset-password" class="form-label">{{__("pages.reset_password.password")}}</label>
                        <input class="form-control" type="password" id="reset-password" name="password"/>
                        <small class="text-danger" id="reset-passwordError"></small>
                    </div>
                    <div>
                        <label for="reset-password_confirmation"
                               class="form-label">{{__("pages.reset_password.confirm_password")}}</label>
                        <input class="form-control" type="password" id="reset-password_confirmation"
                               name="password_confirmation"/>
                        <small class="text-danger" id="reset-passwordConfirmationError"></small>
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
        const modal = $('#modalResetPassword')
        window.onload = () => {
            const segment = location.pathname.split('/').filter(item => item).shift()
            if (['reset-password'].includes(segment)) {
                modal.modal('show');
            }
        }

        $('.reset-password-form').on('submit', function () {
            $.ajax({
                url: $(this).prop('action'),
                type: 'post',
                dataType: 'json',
                data: $(this).serialize(),
                success: (response) => {
                    modal.modal('hide');
                    Livewire.dispatch('alert', {
                        data: {
                            message: response.message,
                            type: 'success',
                            title: "{{ __('pages.reset_password.successfully') }}"
                        }
                    })
                    setTimeout(() => {
                        location.href = '/'
                    }, 2000)
                },
                error: ({responseJSON: {errors}}) => {
                    displayErrors(errors, 'reset-');
                },
            });

            return false;
        });
    </script>
@endpush
