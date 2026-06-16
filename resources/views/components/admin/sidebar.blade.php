<div class="nk-sidebar nk-sidebar-fixed is-light " data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
        <div class="nk-sidebar-brand">
            <a href="/" class="logo-link nk-sidebar-logo page-title">
                HA
            </a>
        </div>
        <div class="nk-menu-trigger me-n2">
            <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em
                    class="icon ni ni-arrow-left"></em></a>
            <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em
                    class="icon ni ni-menu"></em></a>
        </div>
    </div><!-- .nk-sidebar-element -->
    <div class="nk-sidebar-element">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <li class="nk-menu-item">
                        <a href="{{route('admin.dashboard')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard-fill"></em></span>
                            <span class="nk-menu-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nk-menu-item">
                        <a href="{{route('admin.course.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-book-fill"></em></span>
                            <span class="nk-menu-text">Courses</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.module.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-monitor"></em></span>
                            <span class="nk-menu-text">Modules</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    {{--<li class="nk-menu-item">
                        <a href="{{route('admin.lesson.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-table-view"></em></span>
                            <span class="nk-menu-text">Lessons</span>
                        </a>
                    </li>--}}<!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-linux"></em></span>
                            <span class="nk-menu-text">Laboratories</span>
                        </a>
                        <ul class="nk-menu-sub" style="display: block;">
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.laboratory.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">List</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.instance.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">Active instances</span></a>
                            </li>
                        </ul>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.category.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-link-group"></em></span>
                            <span class="nk-menu-text">Categories</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.level.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-diamond-fill"></em></span>
                            <span class="nk-menu-text">Difficulty Levels</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-users-fill"></em></span>
                            <span class="nk-menu-text">Users</span>
                        </a>
                        <ul class="nk-menu-sub" style="display: none;">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.user.index')}}" class="nk-menu-link"><span class="nk-menu-text">Users list</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.comment.index')}}" class="nk-menu-link"><span
                                        class="nk-menu-text">Comments list</span></a>
                            </li>
                            <li class="nk-menu-item active">
                                <a href="#" class="nk-menu-link nk-menu-toggle"><span
                                        class="nk-menu-text">Reviews list</span></a>
                                <ul class="nk-menu-sub" style="display: block;">
                                    <li class="nk-menu-item">
                                        <a href="{{route('admin.review-course.index')}}" class="nk-menu-link"><span
                                                class="nk-menu-text">Courses</span></a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="{{route('admin.review-laboratory.index')}}" class="nk-menu-link"><span
                                                class="nk-menu-text">Laboratory</span></a>
                                    </li>
                                </ul>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li>
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-property-add"></em></span>
                            <span class="nk-menu-text">Enrolement</span>
                        </a>
                        <ul class="nk-menu-sub" style="display: none;">
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.enrolement.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">Users list</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.invoice.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">Invoice list</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li>
                    <li class="nk-menu-item">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-file-docs"></em></span>
                            <span class="nk-menu-text">Pages</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.faq.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">FAQs</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.static-page.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">Static pages</span></a>
                            </li>
                        </ul>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-blogger"></em></span>
                            <span class="nk-menu-text">Blog</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{ route('admin.blog.post.index') }}" class="nk-menu-link"><span
                                        class="nk-menu-text">Posts</span></a>
                            </li>
                        </ul>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.settings.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-setting"></em></span>
                            <span class="nk-menu-text">System Settings</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.notification.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-bell"></em></span>
                            <span class="nk-menu-text">Notifications</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                </ul><!-- .nk-menu -->
            </div><!-- .nk-sidebar-menu -->
        </div><!-- .nk-sidebar-content -->
    </div><!-- .nk-sidebar-element -->
</div>
