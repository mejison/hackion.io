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
</head>

<body class="nk-body bg-white npc-default pg-auth">
<div class="nk-app-root">
    <!-- main @s -->
    <div class="nk-main ">
        <!-- wrap @s -->
        <div class="nk-wrap nk-wrap-nosidebar">
            <!-- content @s -->
            <div class="nk-content ">
                <div class="nk-block nk-block-middle nk-auth-body  wide-xs">
                    @yield('content')
                </div>
                <div class="nk-footer nk-auth-footer-full">
                    <div class="container wide-lg">
                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="nk-block-content text-center text-lg-left">
                                    <p class="text-soft">&copy; 2023 Dashlite. All Rights Reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- wrap @e -->
        </div>
        <!-- content @e -->
    </div>
    <!-- main @e -->
</div>
<!-- JavaScript -->
<script src="/admin/assets/js/bundle.js?ver=3.2.3"></script>
<script src="/admin/assets/js/scripts.js?ver=3.2.3"></script>
</body>
</html>
