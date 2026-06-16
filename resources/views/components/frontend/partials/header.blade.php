@guest
    <x-frontend.auth.sign-in></x-frontend.auth.sign-in>
    <x-frontend.auth.sign-up></x-frontend.auth.sign-up>
    <x-frontend.auth.forgot-password></x-frontend.auth.forgot-password>
    <x-frontend.auth.reset-password></x-frontend.auth.reset-password>
@endguest

<header id="header" class="header">
    @auth
        <nav class="header__topbar-loggedin d-none d-lg-block">
            <div class="container">
                <ul class="header__topbar-loggedin-list align-items-center d-flex justify-content-end w-100 list-unstyled text-xs text-uppercase fw-bold m-0">
                    <li>
                        <a href="{{route('account.favorites')}}">{{__('header.topbar.favorites')}}
                            <span class="text-accent">{{auth()->user()->favorites()->count()}}</span>
                        </a>
                    </li>
                    <li class="dropdown">
                        <livewire:frontend.laboratories.current-laboratory :instance="$currentLaboratoryInstance"/>
                    </li>
                    <li class="item-loggout">
                        <form method="POST" id="logout-form" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" aria-current="page">
                                {{__('header.sign_out')}}
                            </button>
                        </form>

                    </li>
                </ul>
            </div>
        </nav>
    @endauth
    <nav class="navbar navbar-expand-lg flex-wrap">
        <div class="w-100">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <a class="navbar-brand" href="/">{{config('app.name')}}</a>

                    @auth
                        <div class="navbar-cta d-flex align-items-center gap-2">
                            <div class="navbar-controls align-items-center d-none d-lg-flex">
                                <div class="navbar-controls__tertiary">
                                    <div class="progress-title progress-title--sm d-flex justify-content-between">
                                        <div>{{__('header.topbar.next_level')}}</div>
                                        <div>{{auth()->user()->pointsToNextLevel}} XP</div>
                                    </div>
                                    <div class="progress progress--sm" role="progressbar">
                                        <div class="progress-bar bg-accent"
                                             style="width: {{auth()->user()->pointsToNextLevelProgress}}%"></div>
                                    </div>
                                </div>

                                <div class="navbar-controls__secondary">
                                    <a href="{{ route('account.favorites') }}"
                                       class="btn btn-outline-secondary btn-lg btn-icon btn-icon-stroke-2">
                                        <svg role="img" stroke="currentColor">
                                            <use xlink:href="/images/icons.svg#heart-outline"></use>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <livewire:frontend.notifications view="desktop"
                                                                         :notifications="$unreadNotifications"
                                                                         :user="auth()->user()"/>
                                    </div>
                                </div>

                                <div class="navbar-controls__primary">
                                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                       aria-expanded="false" style="display:flex">
                                        <div class="dropdown-user">
                                            <div class="dropdown-user__avatar-wrapper">
                                                <x-frontend.partials.user-avatar :user="auth()->user()"/>
                                            </div>

                                            <div class="dropdown-user__content">
                                                <div class="dropdown-user__username">{{ Auth::user()->username }}</div>
                                                <div class="dropdown-user__score">{{ Auth::user()->points }} PX</div>
                                            </div>
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu--profile">
                                        <li>
                                            <h6 class="dropdown-header">{{__('header.user.my_account')}}</h6>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('account.settings') }}">
                                                {{__('header.user.settings')}}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('account.learning') }}">
                                                {{__('pages.learning.title')}}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('account.billing') }}">
                                                {{__('header.user.billing')}}
                                            </a>
                                        </li>
                                        <li>
                                            <h6 class="dropdown-header">{{__('header.user.support')}}</h6>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                               href="{{ route('faq') }}">{{__('header.user.faq')}}</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="">{{__('header.user.contact')}}</a>
                                        </li>
                                    </ul>

                                </div>

                            </div>
                            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                                    aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                        </div>
                    @endauth

                    @guest
                        <div class="navbar-cta d-flex align-items-center gap-2">
                            <div class="navbar-cta-btns d-none align-items-center gap-1 d-lg-flex">
                                <button type="button" class="btn btn-link btn-lg" data-bs-toggle="modal"
                                        data-bs-target="#modalSignIn">
                                    {{__('header.sign_in.title')}}
                                </button>
                                <button type="button" class="btn btn-accent btn-lg" data-bs-toggle="modal"
                                        data-bs-target="#modalSignUp">
                                    {{__('header.sign_up.title')}}
                                </button>
                            </div>
                            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                                    aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                        </div>
                    @endguest
                </div>
            </div>
        </div>

        <div class="header__nav w-100">
            <div class="container">
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                     aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">{{config('app.name')}}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav flex-grow-1">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                   href="{{ route('home') }}">
                                    {{__('header.navbar.home')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                                   href="{{ route('courses.index') }}">
                                    {{__('header.navbar.courses')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('modules.*') ? 'active' : '' }}"
                                   href="{{ route('modules.index') }}">
                                    {{__('header.navbar.modules')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('laboratories.*') ? 'active' : '' }}"
                                   href="{{ route('laboratories.index') }}">
                                    {{__('header.navbar.laboratories')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('ranking') ? 'active' : '' }}"
                                   href="{{ route('ranking') }}">
                                    {{__('header.navbar.ranking')}}
                                </a>
                            </li>
                        </ul>

                        @guest
                            {{-- Sign Up/In (Mobile) --}}
                            <div class="navbar-cta-mobile grid d-lg-none gap-2">
                                <button type="button" class="btn btn-accent g-col-12" data-bs-toggle="modal"
                                        data-bs-target="#modalSignIn">
                                    {{__('header.sign_in.title')}}
                                </button>
                                <button type="button" class="btn btn-link g-col-12" data-bs-toggle="modal"
                                        data-bs-target="#modalSignUp">
                                    {{__('header.sign_up.title')}}
                                </button>
                            </div>
                        @endguest

                        @php($user = auth()->user())

                        @auth
                            <!-- Topbar (logged-in) -->
                            <ul class="navbar-nav navbar-nav--topbar flex-grow-1 d-lg-none">
                                <li class="nav-item dropdown">
                                    <livewire:frontend.laboratories.current-laboratory
                                        :instance="$currentLaboratoryInstance" view="mobile"/>
                                </li>
                            </ul>
                            <!-- Topbar (logged-in) / End -->

                            <!-- Notifications -->
                            <livewire:frontend.notifications view="mobile" :notifications="$unreadNotifications"
                                                             :user="auth()->user()"/>
                            <!-- Notifications / End -->

                            <!-- Profile (Mobile) -->
                            <ul class="navbar-nav navbar-nav--profile flex-grow-1 d-lg-none ">
                                <li class="pt-2 pb-3">
                                    <!-- Dropdown User -->
                                    <div class="dropdown-user">
                                        <div
                                            class="dropdown-user__avatar-wrapper align-items-center justify-content-center d-flex">
                                            <x-frontend.partials.user-avatar :user="$user"/>
                                        </div>
                                        <div class="dropdown-user__content">
                                            <div
                                                class="dropdown-user__name">{{ $user->first_name }} {{ $user->last_name }}</div>
                                            <div class="dropdown-user__username">{{ '@' . $user->username }}</div>
                                        </div>
                                    </div>
                                    <!-- Dropdown User / End -->
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ route('account.learning') }}">
                                        {{__('pages.learning.title')}}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ route('account.favorites') }}">
                                        {{__('pages.favorites.title')}}
                                        <span class="text-accent">{{ $user->favorites->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ route('account.billing') }}">
                                        {{__('header.user.billing')}}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ route('account.settings') }}">
                                        {{__('header.user.settings')}}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <form method="POST" id="logout-form" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="nav-link" aria-current="page">
                                            {{__('header.sign_out')}}
                                        </button>
                                    </form>
                                </li>
                            </ul>

                            <ul class="navbar-nav navbar-nav--profile flex-grow-1 d-lg-none">
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ route('faq') }}">
                                        {{__('header.user.faq')}}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="#">
                                        {{__('header.user.contact')}}
                                    </a>
                                </li>
                            </ul>
                            <!-- Profile (Mobile) / End -->
                        @endauth

                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
