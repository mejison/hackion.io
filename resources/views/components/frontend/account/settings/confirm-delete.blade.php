<div class="modal fade" id="modalConfirmDeleteAccount">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            <div class="modal-header effect-duotone effect-duotone--accent">
                <h3 class="modal-title h2">{{__('pages.confirm_delete.are_you_sure')}}</h3>
                <div class="effect-duotone__layer">
                    <div class="effect-duotone__layer-inner"></div>
                </div>
                <div class="effect-duotone__overlay"></div>
                <div class="effect-duotone__dots"></div>
            </div>
            <div class="modal-body">
                <form action="{{ route('account.password-confirm') }}" method="POST"
                      class="confirm-delete-account-form sign-in-form">
                    @csrf
                    <div>
                        <p>{{__('pages.confirm_delete.text')}}</p>
                    </div>
                    <div>
                        <label for="signin-password" class="form-label">{{__('header.sign_in.password')}}</label>
                        <input class="form-control" type="password" name="password" id="signin-password"
                               placeholder="{{__('header.sign_in.password')}}" required/>
                        <small class="text-danger" id="signin-passwordError"></small>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger btn-lg mb-0 w-100">
                            {{__('pages.confirm_delete.delete')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('.confirm-delete-account-form').on('submit', function (e) {
            e.preventDefault();

            $.ajax({
                url: $(this).prop('action'),
                type: 'post',
                dataType: 'json',
                data: $(this).serialize(),
                success: (response) => {
                    setTimeout(() => {
                        location.href = '/'
                    }, 2000)
                },
                error: ({responseJSON: {errors}}) => {
                    displayErrors(errors, 'signin-');
                }
            });
        });
    </script>
@endpush
