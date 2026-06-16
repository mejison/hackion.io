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
                    <h4 class="nk-block-title">Login</h4>
                </div>
            </div>
            <form action="{{route('admin.login.handle')}}" method="post">
                {{csrf_field()}}
                <div class="form-group">
                    <div class="form-label-group">
                        <label class="form-label" for="email">Username</label>
                    </div>
                    <div class="form-control-wrap">
                        <input type="text" name="username" class="form-control form-control-lg" id="username"
                               placeholder="Enter your username">
                        @error('username')
                        <span id="email-error" class="invalid">{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-label-group">
                        <label class="form-label" for="password">Password</label>
                    </div>
                    <div class="form-control-wrap">
                        <a href="#" class="form-icon form-icon-right passcode-switch lg" data-target="password">
                            <em class="passcode-icon icon-show icon ni ni-eye"></em>
                            <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                        </a>
                        <input type="password" name="password" class="form-control form-control-lg" id="password"
                               placeholder="Enter your passcode">
                        @error('password')
                        <span id="password-error" class="invalid">{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <button class="btn btn-lg btn-primary btn-block">Sign in</button>
                </div>
            </form>
        </div>
    </div>
@endsection
