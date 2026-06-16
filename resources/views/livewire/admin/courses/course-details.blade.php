<div>
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">{{$course->title}}</h3>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Courses', 'link' => route('admin.course.index')], ['text' => 'View course']]"/>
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
                                    <img src="{{$course->thumbPicture}}" alt="">
                                </div>
                                <div class="user-info w-60">
                                    <span class="lead-text"></span>
                                </div>
                                <div style="text-align: right;" class="w-25">
                                    <a class="btn btn-icon btn-trigger"
                                       href="{{route('admin.course.edit', $course)}}"><em class="icon ni ni-edit"></em></a>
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
                                    <a href="#" wire:click.prevent="changeView('modules')"
                                       @if($view == 'modules') class="active" @endif>
                                        <em class="icon ni ni-table-view"></em><span>Modules</span>
                                    </a>
                                </li>
                            </ul>
                        </div><!-- .card-inner -->
                    </div><!-- .card-inner-group -->
                </div><!-- card-aside -->
                <div class="card-inner card-inner-lg">
                    @if($view == 'general-information')
                        <livewire:admin.courses.general-information :course="$course"/>
                    @elseif($view == 'modules')
                        <livewire:admin.courses.modules :course="$course"/>
                    @endif
                </div>
            </div><!-- .card-aside-wrap -->
        </div><!-- .card -->
    </div><!-- .nk-block -->
</div>
