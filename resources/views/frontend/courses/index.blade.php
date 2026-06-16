@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.courses.title')"
                                    :breadcrumbs="[['text' => __('pages.courses.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row gy-5">
                    <livewire:frontend.courses.courses-list/>
                </div>
            </div>
        </div>
    </div>
@endsection
