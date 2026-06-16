<div>
    <form action="#" class="card card--base">
        <div class="card-header">
            <h6 class="card-header__heading">
                @if(empty($creditCards))
                    {{__('pages.settings.select_payment_method')}}
                @else
                    {{__('pages.settings.payment_methods')}}
                @endif
            </h6>
        </div>
        <div class="card-body">
            <p>Selecciona el método de pago donde se cargará el importe de la suscripción.<br>Usaremos el método principal para futuros cargos en caso de que esté habilitada la renovación automática.</p>
            @if(empty($creditCards))
                <div class="row gy-3 gx-3">
                    <div class="col-lg-6">
                        <label class="form-radio-card">
                            <input type="radio" name="payment-method" value="Credit Card"
                                   checked="">
                            <span class="form-radio-card__decor"></span>
                            <span class="form-radio-card__content">
							<span class="form-radio-card__figure">
							  <img src="/images/stripe.png" alt="{{__('pages.settings.credit_or_debit_card')}}">
							</span>
							<span class="form-radio-card__body">
							  <span class="form-radio-card__title">{{__('pages.settings.credit_or_debit_card')}}</span>
							  <span
                                  class="form-radio-card__subtitle">{{__('pages.settings.stripe_payment_provider')}}</span>
							</span>
						  </span>
                        </label>
                    </div>
                    @if($paypalEnabled)
                        <div class="col-lg-6">
                            <label class="form-radio-card">
                                <input type="radio" name="payment-method" value="Credit Card">
                                <span class="form-radio-card__decor"></span>
                                <span class="form-radio-card__content">
							<span class="form-radio-card__figure">
							  <img src="/images/paypal.png" alt="PayPal">
							</span>
							<span class="form-radio-card__body">
							  <span class="form-radio-card__title">PayPal</span>
							  <span class="form-radio-card__subtitle">PayPal Checkout</span>
							</span>
						  </span>
                            </label>
                        </div>
                    @endif
                </div>
            @else
                <div class="row gy-3 gx-3">
                    @foreach($creditCards as $creditCard)
                        <div class="col-lg-12">
                            <label class="form-radio-card">
                                <input type="radio" name="payment-method" id="payment-method-{{$creditCard['id']}}"
                                       wire:model.live="defaultCreditCard"
                                       value="{{$creditCard['id']}}">
                                <span class="form-radio-card__decor"></span>
                                <span class="form-radio-card__content">
									<span class="form-radio-card__figure">
										<img src="/images/{{$creditCard['card']['brand']}}.png"
                                             alt="{{$creditCard['card']['brand']}}">
									</span>
									<span class="form-radio-card__body">
										<span class="form-radio-card__title">
                                            {{ucfirst($creditCard['card']['brand'])}} acabada en {{$creditCard['card']['last4']}}
                                        </span>
										<span class="form-radio-card__subtitle">
                                            {{__('pages.settings.expiry')}} {{$creditCard['card']['exp_month']}}/{{$creditCard['card']['exp_year']}}
                                        </span>
										@if($defaultCreditCard !== $creditCard['id'])
                                            <span class="form-radio-card__links">
												<a href="#" wire:click.prevent="setAsDefault('{{$creditCard['id']}}')">Establecer como principal</a>
												<a href="#"
                                                   wire:click.prevent="deleteCreditCard('{{$creditCard['id']}}')"
                                                   wire:confirm.prompt="Are you sure?\n\nType DELETE to confirm|DELETE"
                                                >Eliminar</a>
											</span>
                                        @endif
									</span>
								</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @isset($creditCard)
            <div class="card-footer py-4 text-end">
                <button type="button" wire:click.prevent="addCreditCard"
                        class="btn btn-outline-secondary">{{__('pages.settings.add_new')}}</button>
            </div>
        @endisset
    </form>

    <livewire:frontend.account.billing.add-credit-card/>
</div>

@script
<script>
    window.onload = () => {
        const query = new URLSearchParams(window.location.search);
        if (query.get('requires_subscription')) {
            window.history.replaceState({}, '', location.pathname);
            $wire.dispatch('alert', [{
                'type': 'danger',
                'title': 'Oops',
                'message': "{{ __('messages.you_need_active_subscription_to_access_to_the_content') }}"
            }])
        }
    }
</script>
@endscript
