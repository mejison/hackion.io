@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.faq')"
                                    :breadcrumbs="[['text' => __('pages.faq')]]"
                                    :orientation="'vertical'"/>

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10 col-lg-8">
                        <div class="prose d-flex flex-column row-gap-5 faq row-gap-lg-7">
                            @foreach($faqArticles as $categoryName =>  $faqs)
                                <div class="faq__item">
                                    <h3 class="faq__item-title">{{ $categoryName }}</h3>
                                    <div class="accordion" id="accordion-general">
                                        @foreach($faqs as $faq)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse-{{$faq->id}}"
                                                            aria-expanded="false" aria-controls="collapse-1">
                                                        {{$faq->title}}
                                                    </button>
                                                </h2>
                                                <div id="collapse-{{$faq->id}}" class="accordion-collapse collapse "
                                                     data-bs-parent="#accordion-faq">
                                                    <div class="accordion-body">
                                                        {{$faq->description}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
