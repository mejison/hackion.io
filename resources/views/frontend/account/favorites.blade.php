@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.favorites.title')"
                                    :breadcrumbs="[['text' => __('pages.favorites.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row gy-6">

                    <x-frontend.partials.account.sidebar/>

                    {{-- Content --}}
                    <div class="col-lg-9 d-flex flex-column gap-4">
                        {{-- Courses --}}
                        <livewire:frontend.favourites.courses-list/>
                        {{-- Courses / End --}}

                        {{-- Modules --}}
                        <livewire:frontend.favourites.modules-list/>
                        {{-- Modules / End --}}

                        {{-- VMs --}}
                        <livewire:frontend.favourites.laboratories-list/>
                        {{-- VMs / End --}}
                    </div>
                    {{-- Content / End --}}
                </div>
            </div>
        </div>
    </div>
@endsection
