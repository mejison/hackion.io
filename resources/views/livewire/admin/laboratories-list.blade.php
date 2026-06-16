<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Laboratories</h3>
                <div class="nk-block-des text-soft">
                    <p>You have total {{$laboratories->total()}} Laboratories.</p>
                </div>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu">
                        <em class="icon ni ni-menu-alt-r"></em>
                    </a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li>
                                <div class="drodown">
                                    <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                       data-bs-toggle="dropdown">
                                        <em class="d-none d-sm-inline icon ni ni-filter-alt"></em>
                                        <span>Filtered By</span>
                                        <em class="dd-indc icon ni ni-chevron-right"></em>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <ul class="link-list-opt no-bdr">
                                            <li>
                                                <a href="#" wire:click.prevent="setActive()">
                                                    <span>All</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click.prevent="setActive(true)">
                                                    <span>Active</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click.prevent="setActive(false)">
                                                    <span>Inactive</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="nk-block-tools-opt d-none d-sm-block">
                                <a href="{{route('admin.laboratory.create')}}" class="btn btn-primary">
                                    <em class="icon ni ni-plus"></em>
                                    <span>Add Laboratory</span>
                                </a>
                            </li>
                            <li class="nk-block-tools-opt d-block d-sm-none" data-bs-toggle="modal"
                                data-bs-target="#modalCreate">
                                <a href="#" class="btn btn-icon btn-primary">
                                    <em class="icon ni ni-plus"></em>
                                </a>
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
                            <th class="nk-tb-col">
                                <a href="#" class="sub-text" wire:click.live.prevent="setOrderBy('id')">
                                    ID<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col">
                                <a href="#" wire:click.live.prevent="setOrderBy('title')" class="sub-text">
                                    Laboratory Name<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-lg">
                                <a href="#" wire:click.live.prevent="setOrderBy('category.name')" class="sub-text">
                                    Category<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-lg">
                                <a href="#" wire:click.live.prevent="setOrderBy('difficulty')" class="sub-text">
                                    Level<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-lg">
                                <a href="#" wire:click.live.prevent="setOrderBy('challenge_id')" class="sub-text">
                                    Challenge id<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-xxl">
                                <a href="#" wire:click.live.prevent="setOrderBy('os')" class="sub-text">
                                    OS<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-mb">
                                <a href="#" wire:click.live.prevent="setOrderBy('points')" class="sub-text">
                                    Points<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-md">
                                <a href="#" wire:click.live.prevent="setOrderBy('active')" class="sub-text">
                                    Status<em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col nk-tb-col-tools text-end">
                                @if(count($selectedIds))
                                    <ul class="nk-tb-actions gx-1">
                                        <li>
                                            <div class="dropdown">
                                                <a href="#" class="btn btn-sm btn-trigger btn-icon dropdown-toggle"
                                                   data-bs-toggle="dropdown" data-offset="0,5">
                                                    <em class="icon ni ni-more-h"></em>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li>
                                                            <a href="#" wire:click.prevent="bulkActivate()">
                                                                <em class="icon ni ni-activity"></em>
                                                                <span>Activate</span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" wire:click.prevent="bulkDeactivate()">
                                                                <em class="icon ni ni-archive"></em>
                                                                <span>Deactivate</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                @endif
                            </th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody>
                        @foreach($laboratories as $laboratory)
                            <tr class="nk-tb-item">
                                <td class="nk-tb-col nk-tb-col-check">
                                    <div class="custom-control custom-control-sm custom-checkbox notext">
                                        <input type="checkbox" wire:model.live="selectedIds.{{$laboratory->id}}"
                                               name="selectedIds" class="custom-control-input"
                                               id="pid-{{$laboratory->id}}">
                                        <label class="custom-control-label" for="pid-{{$laboratory->id}}"></label>
                                    </div>
                                </td>
                                <td class="nk-tb-col">
                                    {{$laboratory->id}}
                                </td>
                                <td class="nk-tb-col">
                                    <a href="{{route('admin.laboratory.edit', $laboratory)}}" class="project-title">
                                        <div class="user-avatar sq bg-purple">
                                            <img src="{{$laboratory->thumbPicture}}" alt="">
                                        </div>
                                        <div class="project-info">
                                            <h6 class="title">{{$laboratory->title}}</h6>
                                        </div>
                                    </a>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span>{{$laboratory->category?->name}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span>{{$laboratory->difficulty}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    {{$laboratory->challenge_id}}
                                </td>
                                <td class="nk-tb-col tb-col-xxl">
                                    {{$laboratory->os}}
                                </td>
                                <td class="nk-tb-col tb-col-mb">
                                    <span>{{$laboratory->points}}</span>
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    @if($laboratory->active)
                                        <span class="badge badge-dim bg-success">Active</span>
                                    @else
                                        <span class="badge badge-dim bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="nk-tb-col nk-tb-col-tools">
                                    <ul class="nk-tb-actions gx-1">
                                        <li>
                                            <div class="drodown">
                                                <a href="#" class="dropdown-toggle btn btn-sm btn-icon btn-trigger"
                                                   data-bs-toggle="dropdown">
                                                    <em class="icon ni ni-more-h"></em>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li>
                                                            <a href="{{route('admin.laboratory.edit', $laboratory)}}">
                                                                <em class="icon ni ni-edit"></em>
                                                                <span>Edit Laboratory</span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a data-bs-toggle="modal"
                                                               wire:click="selectModel({{$laboratory->id}})"
                                                               href="#modalDelete">
                                                                <em class="icon ni ni-delete"></em>
                                                                <span>Delete Laboratory</span>
                                                            </a>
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
                            {{$laboratories->links('vendor.livewire.admin')}}
                        </div>
                    </div><!-- .nk-block-between -->
                </div><!-- .card-inner -->
            </div>
        </div><!-- .card -->
    </div><!-- .nk-block -->
    <!-- .Edit Modal-Content -->
    <div class="modal fade" id="modalDelete" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <a href="#" class="close" data-bs-dismiss="modal">
                    <em class="icon ni ni-cross-sm"></em>
                </a>
                <div class="modal-body modal-body-lg text-center">
                    <div class="nk-modal py-4">
                        <em class="nk-modal-icon icon icon-circle icon-circle-xxl ni ni-cross bg-danger"></em>
                        <h4 class="nk-modal-title">Are You Sure ?</h4>
                        <div class="nk-modal-text mt-n2">
                            <p class="text-soft">This event data will be removed permanently.</p>
                        </div>
                        <ul class="d-flex justify-content-center gx-4 mt-4">
                            <li>
                                <button wire:click="deleteModel()" data-bs-dismiss="modal" id="deleteEvent"
                                        class="btn btn-success">Yes, Delete it
                                </button>
                            </li>
                            <li>
                                <button data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#editEventPopup"
                                        class="btn btn-danger btn-dim">Cancel
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .Delete Modal-content -->
</div>
