<div class="modal fade" id="modalSignIn" tabindex="-1" aria-labelledby="modalSignInLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            <div class="modal-header effect-duotone effect-duotone--accent">
                <h3 class="modal-title h2" id="modalSignInLabel">{{__('header.sign_in.title')}}</h3>
                <div class="effect-duotone__layer">
                    <div class="effect-duotone__layer-inner"></div>
                </div>
                <div class="effect-duotone__overlay"></div>
                <div class="effect-duotone__dots"></div>
            </div>
            <div class="modal-body">
                <form action="{{route('login')}}" method="POST" class="sign-form sign-in-form">
                    @csrf
                    <div>
                        <label for="signin-username" class="form-label">{{__('header.sign_in.username')}}</label>
                        <input class="form-control" type="text" name="username" id="signin-username"
                               placeholder="{{__('header.sign_in.username')}}"/>
                        <small class="text-danger" id="signin-usernameError"></small>
                    </div>
                    <div>
                        <label for="signin-password" class="form-label">{{__('header.sign_in.password')}}</label>
                        <input class="form-control" type="password" name="password" id="signin-password"
                               placeholder="{{__('header.sign_in.password')}}"/>
                        <small class="text-danger" id="signin-passwordError"></small>
                    </div>
                    <div>
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" value="" name="remember" id="remember">
                                <label class="form-check-label form-check-label--alt" for="remember">
                                    {{__('header.sign_in.remember_me')}}
                                </label>
                            </div>
                            <div class="text-sm sign-form__text">
                                {{__('header.sign_in.forgot_password')}}
                                <a href="" data-bs-toggle="modal" data-bs-target="#modalForgotPassword">
                                    {{__('header.sign_in.reset_password')}}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-accent btn-lg mb-0 w-100">
                            {{__('header.sign_in.title')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('.sign-in-form').on('submit', function () {
            $.ajax({
                url: $(this).prop('action'),
                type: 'post',
                dataType: 'json',
                data: $(this).serialize(),
                success: (response) => {
                    location.reload();
                },
                error: ({responseJSON: {errors}}) => {
                    displayErrors(errors, 'signin-');
                }
            });

            return false;
        });
    </script>
@endpush
