<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Users</h3>
                <div class="nk-block-des text-soft">
                    <p>You have total {{$users->total()}} Users.</p>
                </div>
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
                                            <li><a href="#" wire:click.prevent="setActive()"><span>All</span></a></li>
                                            <li><a href="#" wire:click.prevent="setActive(true)"><span>Active</span></a>
                                            </li>
                                            <li><a href="#" wire:click.prevent="setActive(false)"><span>Inactive</span></a>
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
                    <table class="nk-tb-list nk-tb-ulist">
                        <thead>
                        <tr class="nk-tb-item nk-tb-head">
                            <th class="nk-tb-col nk-tb-col-check">
                                <div class="custom-control custom-control-sm custom-checkbox notext">
                                    <input type="checkbox" wire:model.live="selectAll" class="custom-control-input"
                                           id="pid-all">
                                    <label class="custom-control-label" for="pid-all"></label>
                                </div>
                            </th>
                            <th class="nk-tb-col"><span class="sub-text">Username</span></th>
                            <th class="nk-tb-col"><span class="sub-text">First Name</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Last Name</span></th>
                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Email</span></th>
                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Points</span></th>
                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">Email Verified</span></th>
                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">Status</span></th>
                            <th class="nk-tb-col nk-tb-col-tools text-end">
                                <ul class="nk-tb-actions gx-1">
                                    @if(count($selectedIds))
                                        <li>
                                            <div class="dropdown">
                                                <a href="#" class="btn btn-sm btn-trigger btn-icon dropdown-toggle"
                                                   data-bs-toggle="dropdown" data-offset="0,5"><em
                                                        class="icon ni ni-more-h"></em></a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li><a href="#" wire:click.prevent="bulkActivate()"><em
                                                                    class="icon ni ni-activity"></em><span>Activate</span></a>
                                                        </li>
                                                        <li><a href="#" wire:click.prevent="bulkDeactivate()"><em
                                                                    class="icon ni ni-archive"></em><span>Deactivate</span></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    @endif
                                </ul>
                            </th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr class="nk-tb-item">
                                <td class="nk-tb-col nk-tb-col-check">
                                    <div class="custom-control custom-control-sm custom-checkbox notext">
                                        <input type="checkbox" wire:model.live="selectedIds.{{$user->id}}"
                                               name="selectedIds" class="custom-control-input" id="pid-{{$user->id}}">
                                        <label class="custom-control-label" for="pid-{{$user->id}}"></label>
                                    </div>
                                </td>
                                <td class="nk-tb-col">
                                    <a href="{{route('admin.user.show', $user)}}" class="project-title">
                                        <div class="user-avatar sq bg-purple">
                                            <img src="{{$user->getSmallAvatarAttribute()}}" alt="">
                                        </div>
                                        <div class="project-info">
                                            <h6 class="title">{{$user->username}}</h6>
                                        </div>
                                    </a>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span>{{$user->first_name}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span>{{$user->last_name}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span>{{$user->email}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-mb">
                                    <span>{{$user->points}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    @if($user->email_verified_at)
                                        <span class="badge badge-dim bg-success">Verified</span>
                                    @else
                                        <span class="badge badge-dim bg-danger">Not Verified</span>
                                    @endif
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    @if( ! $user->deleted_at)
                                        <span class="badge badge-dim bg-success">Active</span>
                                    @else
                                        <span class="badge badge-dim bg-danger">Not Active</span>
                                    @endif
                                </td>
                                <td class="nk-tb-col nk-tb-col-tools">
                                    <ul class="nk-tb-actions gx-1">
                                        <li>
                                            <div class="drodown">
                                                <a href="#" class="dropdown-toggle btn btn-sm btn-icon btn-trigger"
                                                   data-bs-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li><a href="{{route('admin.user.edit', $user)}}"><em
                                                                    class="icon ni ni-edit"></em><span>Edit User</span></a>
                                                        </li>
                                                        <li><a href="#"
                                                               wire:click.prevent="selectUser({{$user->id}})"><em
                                                                    class="icon ni ni-delete"></em><span>Delete User</span></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                            </tr><!-- .nk-tb-item -->
                        @endforeach
                        </tbody>
                    </table><!-- .nk-tb-list -->
                </div>
                <div class="card-inner">
                    <div class="nk-block-between-md g-3">
                        <div class="g">
                            {{$users->links('vendor.livewire.admin')}}
                        </div>
                    </div><!-- .nk-block-between -->
                </div><!-- .card-inner -->
            </div>
        </div><!-- .card -->
    </div><!-- .nk-block -->
    <!-- .Edit Modal-Content -->
    <div class="modal " id="modalDeleteUser" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content"><a href="#" class="close" data-bs-dismiss="modal"><em
                        class="icon ni ni-cross-sm"></em></a>
                <div class="modal-body modal-body-lg text-center">
                    <div class="nk-modal py-4"><em
                            class="nk-modal-icon icon icon-circle icon-circle-xxl ni ni-cross bg-danger"></em>
                        <h4 class="nk-modal-title">Are You Sure ?</h4>
                        <div class="nk-modal-text mt-n2">
                            <p class="text-soft">This event data will be removed permanently.</p>
                        </div>
                        <ul class="d-flex justify-content-center gx-4 mt-4">
                            <li>
                                <button wire:click="deleteUser()" data-bs-dismiss="modal" class="btn btn-success">Yes,
                                    Delete it
                                </button>
                            </li>
                            <li>
                                <button data-bs-dismiss="modal" class="btn btn-danger btn-dim">Cancel</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .Delete Modal-content -->
</div>

@script
<script>
    $wire.on('open-modal', ([{modal}]) => {
        setTimeout(() => {
            $(modalDeleteUser).modal('show');
        });
    });
</script>
@endscript
