@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.' . $page->slug)"
                                    :breadcrumbs="[['text' => __('pages.' . $page->slug)]]"
                                    :orientation="'vertical'"/>

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10 col-lg-7">
                        <div class="prose">
                            <p class="text-sm mb-3">{{ __('pages.static.last_update') }}
                                : {{ $page->updated_at?->format('d F Y') }}</p>
                            {!! $page->body !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
