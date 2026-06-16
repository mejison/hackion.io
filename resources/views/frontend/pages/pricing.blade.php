@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.pricing.title')"
                                    :breadcrumbs="[['text' => __('pages.pricing.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">

        <div class="content-wrapper">
            <div class="container">
                <livewire:frontend.account.billing.choose-plan/>

                {{-- Pricing FAQ --}}
                <div>
                    <h4 class="mt-12 mb-5">{{ __('pages.pricing.faq') }}</h4>
                    <div class="faq-list">
                        @foreach($faqs as $faq)
                            <div class="faq-list__item">
                                <div class="row">
                                    <div class="col-12 col-lg-4">
                                        <p class="faq-list__question">{{ $faq->title }}</p>
                                    </div>
                                    <div class="col-12 col-lg-8">
                                        <div class="faq-list__answer">{{ $faq->description }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {{-- Pricing FAQ / End --}}
            </div>
        </div>

    </div>
@endsection
