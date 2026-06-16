@extends('layouts.admin-auth')
@section('title', 'Login')
@section('content')
    <div class="brand-logo pb-4 text-center">
        <h2>
            <a href="/" class="logo-link">
                HTML ACADEMY
            </a>
        </h2>
    </div>
    <div class="card">
        <div class="card-inner card-inner-lg">
            <div class="nk-block-head">
                <div class="nk-block-head-content">
                    <h4 class="nk-block-title">Two factor authentication</h4>
                </div>
            </div>
            <form action="{{route('admin.two-factor.login.store')}}" method="post">
                {{csrf_field()}}
                <div class="form-group">
                    <div class="form-label-group">
                        <label class="form-label" for="email">Verification code</label>
                    </div>
                    <div class="form-control-wrap">
                        <input type="text" name="code" class="form-control form-control-lg" id="code"
                               placeholder="Enter your code">
                        @error('code')
                        <span id="email-error" class="invalid">{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <button class="btn btn-lg btn-primary btn-block">Verify</button>
                </div>
            </form>
        </div>
    </div>
@endsection
