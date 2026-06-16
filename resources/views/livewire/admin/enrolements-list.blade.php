<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Enrollment list</h3>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em
                            class="icon ni ni-menu-alt-r"></em></a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li>
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-search"></em>
                                    </div>
                                    <input type="text" wire:model.live.debounce="search" class="form-control"
                                           id="default-04" placeholder="Quick search">
                                </div>
                            </li>
                            <li>
                                <div class="drodown">
                                    <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                       data-bs-toggle="dropdown"><em
                                            class="d-none d-sm-inline icon ni ni-filter-alt"></em><span>Filtered By</span><em
                                            class="dd-indc icon ni ni-chevron-right"></em></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <ul class="link-list-opt no-bdr">
                                            <li><a href="#" wire:click.prevent="setSubscriptionType()"><span>All</span></a>
                                            </li>
                                            <li><a href="#"
                                                   wire:click.prevent="setSubscriptionType(true)"><span>Active</span></a>
                                            </li>
                                            <li><a href="#" wire:click.prevent="setSubscriptionType(false)"><span>Inactive</span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="nk-block-tools-opt d-none d-sm-block" data-bs-toggle="modal"
                                data-bs-target="#modalCreate">
                                {{-- <a href="{{route('admin.user.create')}}" class="btn btn-primary"><em class="icon ni ni-plus"></em><span>Add User</span></a> --}}
                            </li>
                            <li class="nk-block-tools-opt d-block d-sm-none" data-bs-toggle="modal"
                                data-bs-target="#modalCreate">
                                <a href="#" class="btn btn-icon btn-primary"><em class="icon ni ni-plus"></em></a>
                            </li>
                        </ul>
                    </div>
                </div><!-- .toggle-wrap -->
            </div><!-- .nk-block-head-content -->
        </div><!-- .nk-block-between -->
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner p-0">
                    <div class="nk-tb-list nk-tb-ulist">
                        <div class="nk-tb-item nk-tb-head">
                            <div class="nk-tb-col nk-tb-col-check">
                                <div class="custom-control custom-control-sm custom-checkbox notext"><input
                                        type="checkbox" class="custom-control-input" wire:model.live="selectAll"
                                        id="uid"><label class="custom-control-label" for="uid"></label></div>
                            </div>
                            <div class="nk-tb-col"><span class="sub-text">User</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Subscription</span></div>
                            <div class="nk-tb-col tb-col-lg"><span class="sub-text">Subscription Type</span></div>
                            <div class="nk-tb-col tb-col-mb"><span class="sub-text">Expire At</span></div>

                            <div class="nk-tb-col nk-tb-col-tools">
                                <ul class="nk-tb-actions gx-1 my-n1">
                                    @if(count($selectedIds))
                                        <li>
                                            <div class="drodown">
                                                <a href="#" class="dropdown-toggle btn btn-sm btn-icon btn-trigger"
                                                   data-bs-toggle="dropdown" aria-expanded="false"><em
                                                        class="icon ni ni-more-h"></em></a>
                                                <div class="dropdown-menu dropdown-menu-end" style="">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li>
                                                            <a href="#"
                                                               wire:click.prevent="bulkSuspend()">
                                                                <em class="icon ni ni-na"></em>
                                                                <span>Suspend Selected</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                        @foreach($users as $user)
                            @php($subscription = $user->subscription ?? false )
                            <div class="nk-tb-item">
                                <div class="nk-tb-col nk-tb-col-check">
                                    <div class="custom-control custom-control-sm custom-checkbox notext"><input
                                            type="checkbox" class="custom-control-input" id="pid-{{$user->id}}"
                                            wire:model.live="selectedIds.{{$user->id}}"><label
                                            class="custom-control-label" for="pid-{{$user->id}}"></label></div>
                                </div>
                                <div class="nk-tb-col">
                                    <a href="{{ route('admin.user.show', $user) }}">
                                        <div class="user-card">
                                            <div class="user-avatar bg-primary">
                                                <img src="{{ $user->smallAvatar }}"/>
                                            </div>
                                            <div class="user-info">
												<span class="tb-lead">{{ $user->first_name }} {{ $user->last_name }}
													<span class="dot dot-success d-md-none ms-1"></span>
												</span>
                                                <span>{{ $user->email }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="nk-tb-col tb-col-md">
                                    @if($subscription)
                                        <a href="#">{{ __(config('services.stripe.plan_name')) }}</a>
                                    @else
                                        <span>—</span>
                                    @endif
                                </div>
                                <div class="nk-tb-col tb-col-md">
                                    @if($subscription)
                                        <div>
                                            {{ str($subscription->plan->interval)->ucfirst() . 'ly' }}
                                        </div>
                                        <span>{{ $this->{$subscription->plan->interval . 'lyPrice'} }}€ / {{ $subscription->plan->interval }}</span>
                                    @else
                                        <span> — </span>
                                    @endif
                                </div>
                                <div class="nk-tb-col tb-col-lg">
                                    <div>
                                        @if($subscription)
                                            @php($current_period_end = now()->parse($subscription->current_period_end))
                                            @php($daysLeft = $subscription ? now()->diffInDays($current_period_end) : false)
                                            <div
                                                class="{{ now() < $current_period_end ? 'text-success' : 'text-danger' }}">{{ $current_period_end->toDateString() }}</div>
                                            <span>{{ $daysLeft > 0 ?  $daysLeft . ' days left' : 'expired' }}</span>
                                        @else
                                            <span> — </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="nk-tb-col nk-tb-col-tools">
                                    <ul class="nk-tb-actions gx-1">
                                        <li>
                                            <div class="drodown">
                                                <a href="#" class="dropdown-toggle btn btn-sm btn-icon btn-trigger"
                                                   data-bs-toggle="dropdown" aria-expanded="false"><em
                                                        class="icon ni ni-more-h"></em></a>
                                                <div class="dropdown-menu dropdown-menu-end" style="">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li><a href="#" wire:click.prevent="suspend({{$user->id}})"><em
                                                                    class="icon ni ni-na"></em><span>Suspend</span></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div><!-- .nk-tb-item -->
                        @endforeach
                    </div><!-- .nk-tb-list -->
                </div>
                <div class="card-inner">
                    <div class="nk-block-between-md g-3">
                        <div class="g">
                            @if( ! $users->count())
                                <div class="text-center w-100">
                                    <span>The list is empty</span>
                                </div>
                            @endif

                            {{$users->links('vendor.livewire.admin')}}
                        </div>
                    </div><!-- .nk-block-between -->
                </div><!-- .card-inner -->
            </div>
        </div><!-- .card -->
    </div><!-- .nk-block -->
