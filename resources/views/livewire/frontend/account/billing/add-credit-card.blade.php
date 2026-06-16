<div {!! $showForm ? '' : 'style="display:none"' !!}>
    <form action="#" class="card card--base mt-4" id="payment-form">
        <div class="card-header">
            <h6 class="card-header__heading">
                {{__('pages.settings.add_credit_card')}}
            </h6>
        </div>
        <div class="card-body">
            <div id="payment-element">
                {{--Stripe.js injects the Payment Element--}}
            </div>
            <div id="payment-message" class="hidden text-danger text-sm"></div>
        </div>
        <div class="card-footer py-4 text-end">
            <button wire:click.prevent="closeForm" class="btn btn-link mr-2">{{__('pages.settings.cancel')}}</button>
            <button type="submit" class="btn btn-accent" id="createCardBtn">
                <div class="spinner hidden" id="spinner"></div>
                <span id="createCardBtn-text">{{__('pages.settings.add')}}</span>
            </button>
        </div>
    </form>
    <style>
        .spinner {
            width: 16px;
            height: 16px;
            margin-right: 5px;
            border: 2px solid #FFF;
            border-bottom-color: transparent;
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        .hidden {
            display: none;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</div>
