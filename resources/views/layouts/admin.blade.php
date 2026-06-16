<!DOCTYPE html>
<html lang="zxx" class="js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="/admin/images/favicon.png">
    <!-- Page Title  -->
    <title>@yield('title', 'Dashboard') | {{config('app.name')}}</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="/admin/assets/css/dashlite.css?ver=3.2.3">
    <link id="skin-default" rel="stylesheet" href="/admin/assets/css/theme.css?ver=3.2.3">
    @vite('resources/scss/admin/editors/quill.scss')
    @livewireStyles

    <script src="/admin/assets/js/bundle.js?ver=3.2.3"></script>
    <script src="/admin/assets/js/scripts.js?ver=3.2.3"></script>
    <script src="/admin/assets/js/libs/editors/quill.js?ver=3.2.3"></script>
    <script src="/admin/assets/js/charts/chart-lms.js?ver=3.2.3"></script>
    <script src="/admin/assets/js/libs/editors/tidy_html5.js"></script>
</head>

<body class="nk-body bg-lighter npc-general has-sidebar ">
<div class="nk-app-root">
    <!-- main @s -->
    <div class="nk-main ">
        <!-- sidebar @s -->
        <x-admin.sidebar/>
        <!-- sidebar @e -->
        <!-- wrap @s -->
        <div class="nk-wrap ">
            <!-- main header @s -->
            <x-admin.header/>
            <!-- main header @e -->
            <!-- content @s -->
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            @if(session()->has('success'))
                                <div class="alert alert-pro alert-primary">
                                    <div class="alert-text">
                                        <h6>{{session('success')}}</h6>
                                    </div>
                                </div>
                            @endif
                            @if(session()->has('error'))
                                <div class="alert alert-pro alert-danger">
                                    <div class="alert-text">
                                        <h6>{{session('error')}}</h6>
                                    </div>
                                </div>
                            @endif
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
            <!-- content @e -->
            <!-- footer @s -->
            <x-admin.footer/>
            <!-- footer @e -->
        </div>
        <!-- wrap @e -->
    </div>
    <!-- main @e -->
</div>
@livewireScripts
@stack('scripts')
</body>
</html>
