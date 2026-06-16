<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Categories</h3>
                <div class="nk-block-des text-soft">
                    <p>You have total {{$categories->total()}} Categories.</p>
                </div>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em
                            class="icon ni ni-menu-alt-r"></em></a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li class="nk-block-tools-opt d-none d-sm-block" wire:click="modalCreate"
                                data-bs-toggle="modal" data-bs-target="#modalCreate">
                                <a href="#" class="btn btn-primary"><em
                                        class="icon ni ni-plus"></em><span>Add Category</span></a>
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
                            <th class="nk-tb-col">
                                <a href="#" class="sub-text" wire:click.live.prevent="setOrderBy('id')">
                                    ID
                                    <em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col">
                                <a href="#" class="sub-text" wire:click.live.prevent="setOrderBy('name')">
                                    Name
                                    <em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col">
                                <a href="#" class="sub-text" wire:click.live.prevent="setOrderBy('type')">
                                    Type
                                    <em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col"><span class="sub-text">Status</span></th>
                            <th class="nk-tb-col nk-tb-col-tools text-end">

                            </th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody>
                        @foreach($categories as $category)
                            <tr class="nk-tb-item">
                                <td class="nk-tb-col">
                                    {{$category->id}}
                                </td>
                                <td class="nk-tb-col">
                                    <a href="#" class="project-title">
                                        <h6 class="title">{{$category->name}}</h6>
                                    </a>
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    {{$category->type}}
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    @if($category->active)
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
                                                   data-bs-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <ul class="link-list-opt no-bdr">
                                                        <li><a data-bs-toggle="modal"
                                                               wire:click="selectModelForUpdate({{$category->id}})"
                                                               href="#modalEdit"><em class="icon ni ni-edit"></em><span>Edit Category</span></a>
                                                        </li>
                                                        <li><a data-bs-toggle="modal"
                                                               wire:click="selectModel({{$category->id}})"
                                                               href="#modalDelete"><em
                                                                    class="icon ni ni-delete"></em><span>Delete Category</span></a>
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
                            {{$categories->links('vendor.livewire.admin')}}
                        </div>
                    </div><!-- .nk-block-between -->
                </div><!-- .card-inner -->
            </div>
        </div><!-- .card -->
    </div><!-- .nk-block -->
    <!-- .Edit Modal-Content -->
    <div class="modal fade" id="modalDelete" wire:ignore.self>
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
    <div class="modal fade" id="modalCreate" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <a href="#" class="close" data-bs-dismiss="modal" aria-label="Close"> <em
                        class="icon ni ni-cross-sm"></em></a>
                <div class="modal-body modal-body-md">
                    <h5 class="title">Add Category</h5>
                    <form action="#" wire:submit.prevent="createCategory" class="pt-2">
                        <div class="form-group">
                            <label class="form-label" for="full-name">Category Name</label>
                            <div class="form-control-wrap">
                                <input type="text" required wire:model="name" class="form-control" id="full-name"
                                       placeholder="e.g. Web Development">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="active">Type</label>
                            <div class="form-control-wrap">
                                <select wire:model="type" class="form-select" id="type">
                                    @foreach(\App\Models\Category::TYPES as $type)
                                        <option value="{{$type}}">{{$type}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="active">Status</label>
                            <div class="form-control-wrap">
                                <select wire:model="active" class="form-select" id="active">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <button data-bs-dismiss="modal" type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalEdit" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <a href="#" class="close" data-bs-dismiss="modal" aria-label="Close"> <em
                        class="icon ni ni-cross-sm"></em></a>
                <div class="modal-body modal-body-md">
                    <h5 class="title">Edit Category</h5>
                    <form action="#" wire:submit.prevent="updateCategory" class="pt-2">
                        <div class="form-group">
                            <label class="form-label" for="full-name-edit">Category Name</label>
                            <div class="form-control-wrap">
                                <input type="text" required wire:model="name" class="form-control" id="full-name-edit"
                                       placeholder="e.g. Web Development">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="active">Type</label>
                            <div class="form-control-wrap">
                                <select wire:model="type" class="form-select" id="type">
                                    @foreach(\App\Models\Category::TYPES as $type)
                                        <option value="{{$type}}">{{$type}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="active">Status</label>
                            <div class="form-control-wrap">
                                <select wire:model="active" class="form-select" id="active">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <button data-bs-dismiss="modal" type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
