<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">FAQs</h3>
                <div class="nk-block-des text-soft">
                    <p>You have total {{$faqs->total()}} FAQs.</p>
                </div>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em
                            class="icon ni ni-menu-alt-r"></em></a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li>
                                <div class="drodown">
                                    <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                       data-bs-toggle="dropdown"><em
                                            class="d-none d-sm-inline icon ni ni-filter-alt"></em><span>Filtered</span><em
                                            class="dd-indc icon ni ni-chevron-right"></em></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <ul class="link-list-opt no-bdr">
                                            <li><a href="#"
                                                   wire:click.prevent="setFilterCategory()"><span>All</span></a></li>
                                            @foreach($categories as $category)
                                                <li>
                                                    <a href="#"
                                                       wire:click.prevent="setFilterCategory({{$category->id}})">
                                                        <span>{{ $category->name }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="nk-block-tools-opt d-none d-sm-block" data-bs-toggle="modal"
                                data-bs-target="#modalCreate">
                                <a href="#" class="btn btn-primary"><em
                                        class="icon ni ni-plus"></em><span>Add FAQ</span></a>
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
                            <th class="nk-tb-col"><span class="sub-text"></span></th>
                            <th class="nk-tb-col tb-col-lg">
                                <a href="#" class="sub-text d-flex align-items-center"
                                   wire:click.live.prevent="setOrderBy('id')">
                                    ID
                                    <em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-lg">
                                <a href="#" class="sub-text d-flex align-items-center"
                                   wire:click.live.prevent="setOrderBy('title')">
                                    Name
                                    <em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col tb-col-lg">
                                <a href="#" class="sub-text d-flex align-items-center"
                                   wire:click.live.prevent="setOrderBy('category.name')">
                                    Category
                                    <em class="icon ni ni-sort"></em>
                                </a>
                            </th>
                            <th class="nk-tb-col nk-tb-col-tools text-end">

                            </th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody id="dragContainer">
                        @foreach($faqs as $faq)
                            <tr class="nk-tb-item">
                                <td class="nk-tb-col">
                                    <span class="handle"></span>
                                    <input type="hidden" class="model-id" value="{{$faq->id}}">
                                </td>
                                <td class="nk-tb-col">
                                    {{$faq->id}}
                                </td>
                                <td class="nk-tb-col">
                                    <a href="#" class="project-title">
                                        <h6 class="title">{{$faq->title}}</h6>
                                    </a>
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    {{$faq->category?->name}}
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
                                                               wire:click="selectModelForUpdate({{$faq->id}})"
                                                               href="#modalEdit"><em class="icon ni ni-edit"></em><span>Edit FAQ</span></a>
                                                        </li>
                                                        <li><a data-bs-toggle="modal"
                                                               wire:click="selectModel({{$faq->id}})"
                                                               href="#modalDelete"><em
                                                                    class="icon ni ni-delete"></em><span>Delete FAQ</span></a>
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
                            {{$faqs->links('vendor.livewire.admin')}}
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
                            <p class="text-soft">This record will be removed permanently.</p>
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
                    <h5 class="title">Add FAQ</h5>
                    <form action="#" wire:submit.prevent="createFAQ" class="pt-2">
                        <div class="form-group">
                            <label class="form-label" for="title">Title</label>
                            <div class="form-control-wrap">
                                <input type="text" required wire:model="title" class="form-control" id="title"
                                       placeholder="e.g. Web Development">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <div class="form-control-wrap">
                                <textarea required wire:model="description" class="form-control" id="description"
                                          placeholder="e.g. Web Development"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="active">Category</label>
                            <div class="form-control-wrap">
                                <select wire:model="category_id" class="form-select" id="category_id">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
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
                    <h5 class="title">Edit FAQ</h5>
                    <form action="#" wire:submit.prevent="updateFaq" class="pt-2">
                        <div class="form-group">
                            <label class="form-label" for="title">Title</label>
                            <div class="form-control-wrap">
                                <input type="text" required wire:model="title" class="form-control" id="title"
                                       placeholder="e.g. Web Development">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <div class="form-control-wrap">
                                <textarea required wire:model="description" class="form-control" id="description"
                                          placeholder="e.g. Web Development"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="category_id">Category</label>
                            <div class="form-control-wrap">
                                <select wire:model="category_id" class="form-select" id="category_id">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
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
@script
<script>
    $wire.on('faq-created', () => {
        $('#modalCreate').modal('hide');
    });
    $wire.on('faq-updated', () => {
        $('#modalEdit').modal('hide');
    });

    const dragulaContainer = dragula([document.querySelector('#dragContainer')]);

    dragulaContainer.on('drop', function (a, b) {
        const sortedData = [];
        let sortValue = 100;

        $('#dragContainer').find('tr').each(function () {
            sortedData.push({
                id: $(this).find('.model-id').val(),
                pos: sortValue
            });

            sortValue += 100;
        });

        Livewire.dispatch('sort-faqs', sortedData);
    })
</script>
@endscript
