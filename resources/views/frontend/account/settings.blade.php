@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.settings.title')"
                                    :breadcrumbs="[['text' => __('pages.settings.title')]]"
                                    :orientation="'horizontal'"/>

    <div class="flex flex-grow-1">

        <div class="content-wrapper">
            <div class="container">
                <div class="row gy-6">

                    <x-frontend.partials.account.sidebar/>

                    {{-- Content --}}
                    <div class="col-lg-9 d-flex flex-column gap-4">
                        {{-- Email verification --}}
                        @if( ! auth()->user()->hasVerifiedEmail())
                            <livewire:frontend.account.settings.email-verification/>
                        @endif

                        {{-- Personal Information --}}
                        <livewire:frontend.account.settings.personal-information/>
                        {{-- Personal Information / End --}}

                        {{-- Change Password --}}
                        <livewire:frontend.account.settings.change-password/>
                        {{-- Change Password / End --}}

                        {{-- Privacy --}}
                        <livewire:frontend.account.settings.privacy/>
                        {{-- Privacy / End --}}

                        {{-- Delete Account --}}
                        <livewire:frontend.account.settings.delete-account/>
                        {{-- Delete Account / End --}}

                        <livewire:alerts :key="uniqid()"/>
                    </div>

                    {{-- Content / End --}}
                </div>
            </div>
        </div>

    </div>

    <x-frontend.account.settings.confirm-delete/>
@endsection
