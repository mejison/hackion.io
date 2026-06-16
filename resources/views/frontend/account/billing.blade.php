@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.billing.title')"
                                    :breadcrumbs="[['text' => __('pages.billing.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">

        <div class="content-wrapper">
            <div class="container">
                <div class="row gy-6">

                    <x-frontend.partials.account.sidebar/>

                    {{-- Content --}}
                    <div class="col-lg-9 d-flex flex-column gap-4">
                        @isset($user->subscription_id)
                            {{-- Billing Plan --}}
                            <livewire:frontend.account.billing.subscription-info/>
                            {{-- Billing Plan / End --}}
                        @else
                            {{-- Pricing --}}
                            <livewire:frontend.account.billing.choose-plan billing-page=true/>
                                {{-- Pricing / End --}}
                                @endisset

                                {{-- Payment Method --}}
                                <livewire:frontend.account.billing.payment-method/>
                                {{-- Payment Method / End --}}

                                {{-- Billing History --}}
                                <livewire:frontend.account.billing.history/>
                            {{-- Billing History / End --}}
                    </div>
                    {{-- Content / End --}}
                </div>
            </div>
        </div>

    </div>

@endsection
@push('js')
    <script src="https://js.stripe.com/v3/"></script>
    @vite('resources/js/frontend/stripe.js')
@endpush
