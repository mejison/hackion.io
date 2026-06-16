@extends('layouts.admin')

@section('title', 'Two factor authentication')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <h2 class="nk-block-title fw-normal">Two factor authentication</h2>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Dashboard', 'link' => route('admin.dashboard')], ['text' => 'Two factor authentication']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h3 class="card-title">Two factor authentication</h3>
                </div>
                <form method="POST"
                      action="{{ auth()->user()->two_factor_secret && !auth()->user()->two_factor_confirmed_at ? route('admin.two-fa.confirm') : route('admin.two-fa.enable') }}">
                    @csrf

                    @if(auth()->user()->two_factor_secret)
                        <p class="mb-2">Two factor authentication is enabled.</p>
                        <h5 class="mb-0">QR Code for authenticator applications</h5>
                        <div class="py-2">
                            {!!  auth()->user()->twoFactorQrCodeSvg() !!}
                        </div>
                        @if(auth()->user()->two_factor_confirmed_at)
                            <h3>Recovery codes</h3>
                            <ul class="mb-3">
                                @foreach(auth()->user()->recoveryCodes() as $code)
                                    <li>{{ $code }}</li>
                                @endforeach
                            </ul>
                            @method('DELETE')
                            <button class="btn btn-danger">Disable</button>
                        @else
                            @if($errors->any())
                                {!! implode('', $errors->all('<strong class="text-danger">:message</strong>')) !!}
                            @endif
                            <div class="d-flex">
                                <input name="code" class="form-control w-25" required/>
                                <button style="margin-left: 20px" class="btn btn-primary" type="submit">Validate 2FA
                                </button>
                            </div>
                            @if($error = ($errors->getBag('confirmTwoFactorAuthentication')->getMessages()['code'][0] ?? ''))
                                <strong class="text-danger">{{$error}}</strong>
                                @enderror
                            @endif
                            @else
                                <h5>You have not enabled two factor authentication</h5>
                                <p class="mb-2">When two factor authentication enabled, you will be performed for a
                                    sucre, random token during authentication.
                                    <br>You may retrieve this token from your phone's Google Authenticator program.</p>
                                <button class="btn btn-primary">Enable</button>
                            @endif
                </form>
            </div>
        </div>
    </div><!-- .nk-block -->
@endsection
