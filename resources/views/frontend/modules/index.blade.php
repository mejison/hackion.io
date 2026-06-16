@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.modules.title')"
                                    :breadcrumbs="[['text' => __('pages.modules.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">

        <div class="content-wrapper">
            <div class="container">

                <div class="row gy-5">
                    <livewire:frontend.modules.modules-list/>
                </div>
            </div>
        </div>

    </div>
@endsection
