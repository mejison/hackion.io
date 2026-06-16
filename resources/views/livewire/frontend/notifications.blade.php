<div>
    @if($view == 'desktop')
        <button type="button"
                class="btn btn-outline-secondary btn-lg btn-icon btn-icon-stroke-2 dropdown-toggle dropdown-toggle--notification"
                role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <svg role="img" stroke="currentColor">
                <use xlink:href="/images/icons.svg#bell-outline"></use>
            </svg>
            @php($unreadNotificationsCount = auth()->user()->getUnreadNotificationsTopBar()->count())
            @if($unreadNotificationsCount)
                <span class="btn__bull"></span>
            @endif
        </button>

        <ul class="dropdown-menu dropdown-menu-end dropdown-menu--notification">
            <li>
                <div class="dropdown-header">
                    <h6 class="dropdown-header__title">{{ __('pages.notifications.notifications') }}</h6>
                    @if($unreadNotificationsCount)
                        <button wire:click="markAllAsRead"
                                class="btn btn-sm btn-outline-secondary">{{ __('pages.notifications.mark_all_as_read') }}
                        </button>
                    @endif
                </div>
            </li>
            <li class="dropdown-wrapper">
                <div>
                    @forelse (auth()->user()->getUnreadNotificationsTopBar()->get() as $notification)
                        <div class="dropdown-item">
                            <div class="dropdown-item__icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5"
                                     stroke="currentColor"
                                     class="dropdown-item__icon">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
                                </svg>
                            </div>
                            <div class="dropdown-item__content">
                                {{ $notification->data['content'] ?? "" }}

                                <div
                                    class="dropdown-item__timestamp">{{ $notification->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="dropdown-item">
                            {{ __('pages.notifications.there_are_no_notifications_yet') }}
                        </div>
                    @endforelse
                </div>
            </li>
        </ul>
    @else
        <ul class="navbar-nav navbar-nav--profile flex-grow-1 d-lg-none">
            <li class="nav-item dropdown">
                @php($unreadNotificationsCount = auth()->user()->getUnreadNotificationsTopBar()->count())
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                   aria-expanded="false">
                    {{ __('pages.notifications.notifications') }}
                    @if($unreadNotificationsCount)
                        🔴
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu--notification">

                    @if($unreadNotificationsCount)
                        <li>
                            <div class="dropdown-item">
                                <button wire:click="markAllAsRead"
                                        class="btn btn-sm btn-outline-secondary">{{ __('pages.notifications.mark_all_as_read') }}
                                </button>
                            </div>
                        </li>
                    @endif
                    @forelse (auth()->user()->getUnreadNotificationsTopBar()->get() as $notification)
                        <li>
                            <div class="dropdown-item">
                                <div class="dropdown-item__icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.5"
                                         stroke="currentColor" class="dropdown-item__icon">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
                                    </svg>

                                </div>
                                <div class="dropdown-item__content">
                                    {{ $notification->data['content'] ?? "" }}

                                    <div
                                        class="dropdown-item__timestamp">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li>
                            <div class="dropdown-item">
                                {{ __('pages.notifications.there_are_no_notifications_yet') }}
                            </div>
                        </li>
                    @endforelse
                </ul>
            </li>
        </ul>
    @endif

    <!-- Admin Notifications -->
    @php($unreadNotificationsCount = auth()->user()->getUnreadNotificationsFromAdmin()->count())

    @if($unreadNotificationsCount && $view == 'mobile')
        <div class="toast-container position-fixed end-0 p-3 bottom-0">
            @foreach(auth()->user()->getUnreadNotificationsFromAdmin()->get() as $notification)
                @if($notification->data['content']['type'] == 'toast')
                    <!-- Toast (Admin Notification) -->
                    <!-- Toast: Admin Notification -->
                    <div id="liveToast" class="toast toast--admin fade show" role="alert" aria-live="assertive"
                         aria-atomic="true">
                        <div class="toast-header">
                            <img src="/images/samples/avatar-4-lg.png" class="toast__avatar" alt="User Avatar">
                            <button type="button" class="btn-close toast__close"
                                    wire:click="markAdminAsRead('{{ $notification->id }}')" data-bs-dismiss="toast"
                                    aria-label="Close"></button>
                        </div>
                        <div class="toast-body text-center">
                            <h6>{{ __('pages.notifications.admin_notification') }}</h6>
                            {!! $notification->data['content']['description'] !!}
                        </div>
                    </div>
                    <!-- Toast: Admin Notification / End -->
                    <!-- Toast / End -->
                @endif
            @endforeach
        </div>

        @foreach(auth()->user()->getUnreadNotificationsFromAdmin()->get() as $notification)
            @if($notification->data['content']['type'] == 'modal')
                <!-- Modal: Popup -->
                <div class="modal fade show" id="modalPopup" tabindex="-1" backdrop="false"
                     aria-labelledby="modalPopupLabel" style="display: block;" aria-modal="true" role="dialog">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <button type="button" class="btn-close"
                                    wire:click="markAdminAsRead('{{ $notification->id }}')" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            <div class="row g-0">
                                <div class="col-lg-6">
                                    <div
                                        class="modal-header modal-header--popup effect-duotone effect-duotone--accent flex h-100">
                                        <!-- Duotone Effect -->
                                        <div class="effect-duotone__layer">
                                            <div class="effect-duotone__layer-inner"></div>
                                        </div>
                                        <div class="effect-duotone__overlay"></div>
                                        <div class="effect-duotone__dots"></div>
                                        <!-- Duotone Effect / End -->
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="modal-body flex h-100 px-5 py-5">
                                        <h3 class="mb-3">{{ __('pages.notifications.admin_notification') }}</h3>
                                        {!! $notification->data['content']['description'] !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-backdrop fade show"></div>
                <!-- Modal: Popup / End -->
            @endif
        @endforeach
    @endif
</div>

@script
<script>
    window.onload = () => {
        window.Echo.private('App.Models.User.{{ auth()->user()->id }}')
            .notification((notification) => {
                if (notification.type.includes('App\\Notifications\\User\\Notification')) {
                    $wire.updateNotifications()
                }
                if (notification.type.includes('App\\Notifications\\User\\AdminNotification')) {
                    $wire.updateNotifications()
                }
            });
    }
</script>
@endscript
