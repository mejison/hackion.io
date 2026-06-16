<div>
    <div class="mb-2 d-flex justify-between">
        <h4 class="mb-0">Sections</h4>
        <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalCreate"
           class="btn btn-primary"><em class="icon ni ni-plus"></em><span>Add Section</span></a>
    </div>
    <div class="card card-stretch">
        <div class="card-inner-group">
            <div class="card-inner p-0">
                <table class="nk-tb-list nk-tb-ulist">
                    <thead>
                    <tr class="nk-tb-item nk-tb-head">
                        <th class="nk-tb-col" style="width: 7%"></th>
                        <th class="nk-tb-col"><span class="sub-text">ID</span></th>
                        <th class="nk-tb-col"><span class="sub-text">Name</span></th>
                        <th class="nk-tb-col"><span class="sub-text">Lessons</span></th>
                        <th class="nk-tb-col"><span class="sub-text">Pos</span></th>
                        <th class="nk-tb-col nk-tb-col-tools text-end">

                        </th>
                    </tr><!-- .nk-tb-item -->
                    </thead>
                    <tbody id="dragContainer">
                    @foreach($sections as $section)
                        <tr class="nk-tb-item dragula-handle">
                            <td class="nk-tb-col">
                                <span class="handle"></span>
                                <input type="hidden" class="model-id" value="{{$section->id}}">
                            </td>
                            <td class="nk-tb-col">
                                {{$section->id}}
                            </td>
                            <td class="nk-tb-col">
                                {{$section->title}}
                            </td>
                            <td class="nk-tb-col">
                                {{$section->lessons_count}}
                            </td>
                            <td class="nk-tb-col">
                                {{$section->pos}}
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
                                                           wire:click="selectModelForUpdate({{$section->id}})"
                                                           href="#modalEdit"><em
                                                                class="icon ni ni-edit"></em><span>Edit</span></a>
                                                    </li>
                                                    <li><a data-bs-toggle="modal"
                                                           wire:click="selectModel({{$section->id}})"
                                                           href="#modalDelete"><em class="icon ni ni-delete"></em><span>Delete</span></a>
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
        </div>
    </div><!-- .card -->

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
                            <p class="text-soft">This record data will be removed permanently.</p>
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
                    <h5 class="title">Add Section</h5>
                    <form action="#" wire:submit.prevent="createSection" class="pt-2">
                        <div class="form-group">
                            <label class="form-label" for="full-name">Name</label>
                            <div class="form-control-wrap">
                                <input type="text" required wire:model="name" class="form-control" id="full-name"
                                       placeholder="e.g. Web Development">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <div class="form-control-wrap">
								<textarea wire:model="description" id="description" required
                                          class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="pos">Sort</label>
                            <div class="form-control-wrap">
                                <input type="number" required wire:model="pos" value="100" class="form-control"
                                       id="pos">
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
                    <h5 class="title">Edit Section</h5>
                    <form action="#" wire:submit.prevent="updateSection" class="pt-2">
                        <div class="form-group">
                            <label class="form-label" for="full-name">Name</label>
                            <div class="form-control-wrap">
                                <input type="text" required wire:model="name" class="form-control" id="full-name"
                                       placeholder="e.g. Web Development">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <div class="form-control-wrap">
								<textarea wire:model="description" id="description" required
                                          class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="pos">Sort</label>
                            <div class="form-control-wrap">
                                <input type="number" required wire:model="pos" value="100" class="form-control"
                                       id="pos">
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
@script
<script>
    const draggableId = "#dragContainer";
    const sortableTable = dragula([document.querySelector(draggableId)]);

    sortableTable.on('dragend', function (row) {
        let sortValue = 100;
        const sortedData = [];
        $(draggableId).find('tr').each(function () {
            sortedData.push({
                id: $(this).find('.model-id').val(),
                pos: sortValue
            });
            sortValue += 100;
        });

        Livewire.dispatch('sort-sections', sortedData);
    });
</script>
@endscript
