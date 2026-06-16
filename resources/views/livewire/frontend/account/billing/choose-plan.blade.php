<div>
    <div class="d-flex justify-content-center">
        {{-- Switch --}}
        <ul class="radio-switch mb-5 radio-switch-pricing">
            <li class="radio-switch__item">
                <input class="radio-switch__input sr-only" type="radio" name="radio-switch-name"
                       id="radio-1" value="" checked="">
                <label class="radio-switch__label" for="radio-1">{{__('pages.billing.annually')}}</label>
            </li>

            <li class="radio-switch__item">
                <input class="radio-switch__input sr-only" type="radio" name="radio-switch-name"
                       id="radio-2" value="">
                <label class="radio-switch__label" for="radio-2">{{__('pages.billing.monthly')}}</label>
                <div aria-hidden="true" class="radio-switch__marker"></div>
            </li>
        </ul>
        {{-- Switch / End --}}
    </div>
    {{-- Pricing Plan --}}
    <div class="pricing pricing-annually">
        <div class="row align-items-stretch">
            <div class="col-12 col-xl-7 col-xxl-8">
                <div class="pricing__info">
                    <h2 class="h3 pricing__info-title">Plan anual</h2>
                    <div>
                        Maximiza tu formación con acceso ilimitado a contenido exclusivo, laboratorios de pentesting,
                        lecciones prácticas, acceso a nuestra comunidad de Discord y asistencia prioritaria. Únete con
                        nuestro plan anual con un descuento del 25% y lleva tu formación en ciberseguridad al siguiente
                        nivel.
                    </div>
                    <div class="pricing__info-features">
                        <div class="h6 pricing__info-subtitle mb-4">{{__('pages.billing.whats_included')}}</div>
                        <ul class="pricing__info-features-list list-unstyled list-check grid m-0 gap-3">
                            <li class="g-col-12 g-col-md-6">25% de descuento</li>
                            <li class="g-col-12 g-col-md-6">Acceso a nuestro Discord</li>
                            <li class="g-col-12 g-col-md-6">Acceso a todo el contenido</li>
                            <li class="g-col-12 g-col-md-6">Soporte prioritario</li>
                            <li class="g-col-12">Laboratorios en instancias dedicadas</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-5 col-xxl-4">
                {{-- Pricing Plan --}}
                <div class="pricing__plan h-100 d-flex flex-column">
                    <div class="pricing__plan-title d-flex flex-column align-items-center">
                        {{--<div class="fw-bold pricing__plan-heading">{{__('pages.billing.unlock_the_full_potential')}}</div>--}}
                        <div class="pricing__plan-price d-flex align-items-baseline gap-2">
                            <div class="pricing__plan-price-amount m-0">{{$annuallyPrice}}€</div>
                            <div class="pricing__plan-price-period text-sm">/ {{__('pages.billing.year')}}</div>
                        </div>
                    </div>
                    <div class="pricing__plan-cta d-flex flex-column align-items-center">
                        <a class="pricing__plan-cta-btn mb-0 btn btn-accent btn-lg"
                           @if ($billingPage) wire:click.prevent="subscribe('annually')"
                           @elseif (!auth()->check()) data-bs-target="#modalSignIn" data-bs-toggle="modal"
                           @else href="{{route('account.billing')}}" @endif>
                            {{__('pages.billing.get_access')}}
                        </a>
                        <div class="pricing__plan-cta-desc text-sm text-center px-xl-3">
                            {{__('pages.billing.secure_payments')}}
                        </div>
                    </div>
                </div>
                {{-- Pricing Plan / End --}}
            </div>
        </div>
    </div>
    <div class="pricing pricing-monthly d-none">
        <div class="row align-items-stretch">
            <div class="col-12 col-xl-7 col-xxl-8">
                <div class="pricing__info">
                    <h2 class="h3 pricing__info-title">Plan mensual</h2>
                    <div>
                        Desbloquea todo tu pontencial con acceso ilimitado a contenido exclusivo, laboratorios de
                        pentesting y lecciones prácticas. Únete y lleva tu formación en ciberseguridad al siguiente
                        nivel.
                    </div>
                    <div class="pricing__info-features">
                        <div class="h6 pricing__info-subtitle mb-4">{{__('pages.billing.whats_included')}}</div>
                        <ul class="pricing__info-features-list list-unstyled list-check grid m-0 gap-3">
                            <li class="g-col-12 g-col-md-6">Acceso a todo el contenido</li>
                            <li class="g-col-12">Laboratorios en instancias dedicadas</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-5 col-xxl-4">
                {{-- Pricing Plan --}}
                <div class="pricing__plan h-100 d-flex flex-column">
                    <div class="pricing__plan-title d-flex flex-column align-items-center">
                        {{--<div class="fw-bold pricing__plan-heading">{{__('pages.billing.unlock_the_full_potential')}}</div>--}}
                        <div class="pricing__plan-price d-flex align-items-baseline gap-2">
                            <div class="pricing__plan-price-amount m-0">{{$monthlyPrice}}€</div>
                            <div class="pricing__plan-price-period text-sm">/ {{__('pages.billing.month')}}</div>
                        </div>
                    </div>
                    <div class="pricing__plan-cta d-flex flex-column align-items-center">
                        <a class="pricing__plan-cta-btn mb-0 btn btn-accent btn-lg"
                           @if ($billingPage) wire:click.prevent="subscribe('monthly')"
                           @elseif (!auth()->check()) data-bs-target="#modalSignIn" data-bs-toggle="modal"
                           @else href="{{route('account.billing')}}" @endif>
                            {{__('pages.billing.get_access')}}
                        </a>
                        <div class="pricing__plan-cta-desc text-sm text-center px-xl-3">
                            {{__('pages.billing.secure_payments')}}
                        </div>
                    </div>
                </div>
                {{-- Pricing Plan / End --}}
            </div>
        </div>
    </div>
    {{-- Pricing Plan / End --}}

    @if ($billingPage)
        <div {!! $clientSecret ?:'style="display:none"' !!}>
            <form id="subscription-form" class="card card--base mt-4">
                <div class="card-body">
                    <div id="subscription-element">
                        Stripe.js injects the Payment Element
                    </div>
                    <div id="subscription-message" class="hidden"></div>
                </div>
                <div class="card-footer py-4 text-end">
                    <button type="submit" class="btn btn-accent" id="paymentBtn">
                        <div class="spinner hidden" id="paymentSpinner"></div>
                        <span id="paymentBtn-text">{{__('pages.billing.pay')}} {{$currentPrice}}€</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

