{{-- Sidebar Navigation --}}
<div class="col-lg-3">
    {{-- Account Nav --}}
    <nav class="account-nav ">
        <ul class="account-nav__list">
            <li class="account-nav__item">
                <a href="{{ route('account.favorites') }}"
                   class="account-nav__link {{ request()->routeIs('account.favorites') ? 'active' : '' }}">
                    <svg role="img" class="account-nav__icon">
                        <use xlink:href="/images/icons.svg#heart-outline"></use>
                    </svg>
                    <span class="account-nav__label">{{__('pages.favorites.title')}}</span>
                </a>
            </li>
            <li class="account-nav__item">
                <a href="{{ route('account.learning') }}"
                   class="account-nav__link {{ request()->routeIs('account.learning') ? 'active' : '' }}">
                    <svg role="img" class="account-nav__icon">
                        <use xlink:href="/images/icons.svg#collection-outline"></use>
                    </svg>
                    <span class="account-nav__label">{{__('pages.learning.title')}}</span>
                </a>
            </li>
            <li class="account-nav__item">
                <a href="{{ route('account.billing') }}"
                   class="account-nav__link {{ request()->routeIs('account.billing') ? 'active' : '' }}">
                    <svg role="img" class="account-nav__icon">
                        <use xlink:href="/images/icons.svg#credit-card-outline"></use>
                    </svg>
                    <span class="account-nav__label">{{__('pages.billing.label')}}</span>
                </a>
            </li>
            <li class="account-nav__item">
                <a href="{{ route('account.settings') }}"
                   class="account-nav__link {{ request()->routeIs('account.settings') ? 'active' : '' }}">
                    <svg role="img" class="account-nav__icon">
                        <use xlink:href="/images/icons.svg#cogs-outline"></use>
                    </svg>
                    <span class="account-nav__label">{{__('pages.settings.title')}}</span>
                </a>
            </li>
        </ul>
        <ul class="account-nav__list">
            <li class="account-nav__item">
                <a href="{{ route('faq') }}" class="account-nav__link ">
                    <svg role="img" class="account-nav__icon">
                        <use xlink:href="/images/icons.svg#question-outline"></use>
                    </svg>
                    <span class="account-nav__label">{{__('pages.faq')}}</span>
                </a>
            </li>
            <li class="account-nav__item">
                <a href="" class="account-nav__link ">
                    <svg role="img" class="account-nav__icon">
                        <use xlink:href="/images/icons.svg#envelope-outline"></use>
                    </svg>
                    <span class="account-nav__label">{{__('pages.contact_us')}}</span>
                </a>
            </li>
        </ul>
    </nav>
    {{-- Account Nav / End --}}
</div>
{{-- Sidebar Navigation / End --}}
