<div>
    @foreach($sections as $section)
        <div class="mb-4">
            <div class="mb-2 d-flex justify-between">
                <h4 class="mb-0 mt-2">{{$section->title}}</h4>
                <a href="{{route('admin.lesson.create', ['section_id' => $section->id])}}"
                   class="btn btn-primary"><em class="icon ni ni-plus"></em><span>Add Lesson</span></a>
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
                                <th class="nk-tb-col"><span class="sub-text">Type</span></th>
                                <th class="nk-tb-col"><span class="sub-text">Duration</span></th>
                                <th class="nk-tb-col"><span class="sub-text">Pos</span></th>
                                <th class="nk-tb-col"><span class="sub-text">Preview badge</span></th>
                                <th class="nk-tb-col nk-tb-col-tools text-end">

                                </th>
                            </tr><!-- .nk-tb-item -->
                            </thead>
                            <tbody id="dragContainer-{{$section->id}}" data-id="{{$section->id}}">
                            @foreach($section->lessons as $lesson)
                                <tr class="nk-tb-item dragula-handle">
                                    <td class="nk-tb-col">
                                        <span class="handle"></span>
                                        <input type="hidden" class="model-id" value="{{$lesson->id}}">
                                    </td>
                                    <td class="nk-tb-col">
                                        {{$lesson->id}}
                                    </td>
                                    <td class="nk-tb-col">
                                        {{$lesson->title}}
                                    </td>
                                    <td class="nk-tb-col">
                                        {{$lesson->type}}
                                    </td>
                                    <td class="nk-tb-col">
                                        {{$lesson->duration_minutes}}
                                    </td>
                                    <td class="nk-tb-col">
                                        {{$lesson->pos}}
                                    </td>
                                    <td class="nk-tb-col">
                                        @if($lesson->is_preview)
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
                                                            <li><a href="{{route('admin.lesson.edit', $lesson)}}"><em
                                                                        class="icon ni ni-edit"></em><span>Edit</span></a>
                                                            </li>
                                                            <li><a data-bs-toggle="modal"
                                                                   wire:click="selectModel({{$lesson->id}})"
                                                                   href="#modalDelete"><em
                                                                        class="icon ni ni-delete"></em><span>Delete</span></a>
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
        </div>
    @endforeach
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
</div>
@script
<script>
    const ids = @json($sections->pluck('id'));
    const dragulaContainers = [];
    for (let i in ids) {
        dragulaContainers.push(document.querySelector('#dragContainer-' + ids[i]));
    }

    const dragulaContainer = dragula(dragulaContainers);

    dragulaContainer.on('drop', function (a, b) {
        const sortedData = [];
        let sortValue;
        $.each(dragulaContainers, function (i, container) {
            sortValue = 100;

            $(container).find('tr').each(function () {
                sortedData.push({
                    section_id: $(container).data('id'),
                    id: $(this).find('.model-id').val(),
                    pos: sortValue
                });

                sortValue += 100;
            });
        });

        Livewire.dispatch('sort-lessons', sortedData);
    })
</script>
@endscript
