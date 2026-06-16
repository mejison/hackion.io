<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark" class="h-100" style="border: 0">
<head>
    <title>@yield('title', config('app.name'))</title>
    @yield('header_tags')
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&display=swap"
        rel="stylesheet">

    @vite('resources/scss/frontend/app.scss')

    @stack('custom_css')
    @livewireStyles

    <script>
        window.AppConfig = @json(resolve('appConfig'));
    </script>
</head>
<body class="h-100">
<div class="site-wrapper d-flex flex-column h-100">
    <livewire:topbar-alert/>

    <x-frontend.partials.header/>

    @yield ('content')

    <x-frontend.partials.footer/>
</div>

<livewire:alerts :key="uniqid()"/>


{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://vjs.zencdn.net/8.5.2/video.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typeit@8.7.1/dist/index.umd.min.js"></script>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"
        integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>

@vite('resources/js/frontend/app.js')

@stack('js')
@stack('scripts')
@livewireScripts
</body>
</html>
