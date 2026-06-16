@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.laboratories.title')"
                                    :breadcrumbs="[['text' => __('pages.laboratories.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">

        <div class="content-wrapper">
            <div class="container">
                <livewire:frontend.laboratories.laboratories-list/>
            </div>
        </div>

    </div>
@endsection
