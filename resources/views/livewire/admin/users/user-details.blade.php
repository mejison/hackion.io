<div>
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">{{$user->title}}</h3>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Users', 'link' => route('admin.user.index')], ['text' => 'View user']]"/>
        </div>
    </div>
    <div class="nk-block">
        <div class="card">
            <div class="card-aside-wrap">
                <div class="card-aside card-aside-left user-aside toggle-slide toggle-slide-left toggle-break-lg">
                    <div class="card-inner-group">
                        <div class="card-inner">
                            <div class="user-card">
                                <div class="user-avatar bg-primary" style="height: 100px; width: 100px;">
                                    <img src="{{$user->smallAvatar}}" alt="">
                                </div>
                                <div class="user-info w-60">
                                    <span class="lead-text"></span>
                                </div>
                                <div style="text-align: right;" class="w-25">
                                    <a class="btn btn-icon btn-trigger" href="{{route('admin.user.edit', $user)}}"><em
                                            class="icon ni ni-edit"></em></a>
                                </div>
                            </div><!-- .user-card -->
                        </div><!-- .card-inner -->

                        <div class="card-inner p-0">
                            <ul class="link-list-menu">
                                <li>
                                    <a href="#" wire:click.prevent="changeView('general-information')"
                                       @if($view == 'general-information') class="active" @endif>
                                        <em class="icon ni ni-view-col"></em><span>General information</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" wire:click.prevent="changeView('course')"
                                       @if($view == 'course') class="active" @endif>
                                        <em class="icon ni ni-book-fill"></em><span>Courses</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" wire:click.prevent="changeView('module')"
                                       @if($view == 'module') class="active" @endif>
                                        <em class="icon ni ni-monitor"></em><span>Modules</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" wire:click.prevent="changeView('laboratory')"
                                       @if($view == 'laboratory') class="active" @endif>
                                        <em class="icon ni ni-linux"></em><span>Laboratories</span>
                                    </a>
                                </li>
                            </ul>
                        </div><!-- .card-inner -->
                    </div><!-- .card-inner-group -->
                </div><!-- card-aside -->
                <div class="card-inner card-inner-lg">
                    @if($view == 'general-information')
                        <livewire:admin.users.general-information :user="$user"/>
                    @elseif($view == 'course')
                        <livewire:admin.users.courses :user="$user"/>
                    @elseif($view == 'module')
                        <livewire:admin.users.modules :user="$user"/>
                    @elseif($view == 'laboratory')
                        <livewire:admin.users.laboratories :user="$user"/>
                    @endif
                </div>
            </div><!-- .card-aside-wrap -->
        </div><!-- .card -->
    </div><!-- .nk-block -->
</div>
