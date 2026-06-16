<div class="modal fade" id="modalSignUp" tabindex="-1" aria-labelledby="modalSignUpLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-header effect-duotone effect-duotone--accent">
                <h3 class="modal-title h2" id="modalSignUpLabel">{{__('header.sign_up.title')}}</h3>
                <div class="effect-duotone__layer">
                    <div class="effect-duotone__layer-inner"></div>
                </div>
                <div class="effect-duotone__overlay"></div>
                <div class="effect-duotone__dots"></div>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{route('register')}}" class="sign-form signup-form">
                    @csrf
                    <div>
                        <label for="first_name" class="form-label">{{__('header.sign_up.name')}}</label>
                        <input class="form-control" type="text" id="first_name" name="first_name"
                               placeholder="{{__('header.sign_up.name')}}"/>
                        <small class="text-danger" id="first_nameError"></small>
                    </div>
                    <div>
                        <label for="email" class="form-label">{{__('header.sign_up.email')}}</label>
                        <input class="form-control" type="email" id="email" name="email"
                               placeholder="{{__('header.sign_up.email')}}"/>
                        <small class="text-danger" id="emailError"></small>
                    </div>
                    <div>
                        <label for="username" class="form-label">{{__("header.sign_up.username")}}</label>
                        <input class="form-control" type="text" id="username" name="username"
                               placeholder="{{__("header.sign_up.username")}}"/>
                        <small class="text-danger" id="usernameError"></small>
                    </div>
                    <div>
                        <label for="password" class="form-label">{{__("header.sign_up.password")}}</label>
                        <input class="form-control" type="password" id="password" name="password"
                               placeholder="{{__("header.sign_up.password")}}"/>
                        <small class="text-danger" id="passwordError"></small>
                    </div>
                    <div>
                        <label for="password_confirmation"
                               class="form-label">{{__("header.sign_up.repeat_password")}}</label>
                        <input class="form-control" type="password" id="password_confirmation"
                               name="password_confirmation" placeholder="{{__("header.sign_up.repeat_password")}}"/>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-accent btn-lg mb-0 w-100">
                            {{__("header.sign_up.create_account")}}
                        </button>
                    </div>
                    <div class="sign-form__text text-sm text-center mt-1">
                        {{__("header.sign_up.by_registering")}}
                        <a href="{{ route('legal') }}">{{__("header.sign_up.terms")}}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('.signup-form').on('submit', function () {
            $.ajax({
                url: $(this).prop('action'),
                type: 'post',
                dataType: 'json',
                data: $(this).serialize(),
                success: (response) => {
                    location.reload();
                },
                error: ({responseJSON: {errors}}) => {
                    displayErrors(errors);
                }
            });

            return false;
        });
    </script>
@endpush
