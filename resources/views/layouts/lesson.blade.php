<!DOCTYPE html>
<html lang="zxx" data-bs-theme="dark" class="h-100">
<head>

    {{-- Basic Page Needs
    ================================================== --}}
    <title>Academy</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="HTML template for Academy site">
    <meta name="author" content="Roman Perevala">
    <meta name="keywords" content="academy, site, learning">

    {{-- Mobile Specific Metas
    ================================================== --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Web Fonts
    ================================================== --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fira+Code&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Roboto+Condensed:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">

    {{-- CSS
    ================================================== --}}
    <link href="https://vjs.zencdn.net/8.5.2/video-js.css" rel="stylesheet"/>
    @vite('resources/scss/frontend/app.scss')
    @vite('resources/scss/frontend/lesson.scss')

    <script>
        window.AppConfig = @json(resolve('appConfig'));
    </script>
</head>
<body class="h-100">
<div class="site-wrapper d-flex flex-column h-100">
    @yield ('content')
</div>
{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"
        integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
<script src="https://unpkg.com/canvas-circular-countdown"></script>

@vite('resources/js/frontend/lesson.js')
<livewire:alerts :key="uniqid()"/>
</body>
</html>
