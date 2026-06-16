<div>
    <div class="mb-4">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner p-0">
                    <table class="nk-tb-list nk-tb-ulist">
                        <thead>
                        <tr class="nk-tb-item nk-tb-head">
                            <th class="nk-tb-col"><span class="sub-text">ID</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Name</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Level</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Lessons</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Completed lessons</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Progress</span></th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody>
                        @foreach($modulesProgress as $progress)
                            <tr class="nk-tb-item dragula-handle">
                                <td class="nk-tb-col">
                                    {{$progress->module->id}}
                                </td>
                                <td class="nk-tb-col">
                                    <a href="{{ route('admin.module.show', $progress->module) }}" target="blank">
                                        {{$progress->module->title}}
                                    </a>
                                </td>
                                <td class="nk-tb-col">
                                    {{$progress->module?->level?->name}}
                                </td>
                                <td class="nk-tb-col">
                                    {{$progress->lessons_count}}
                                </td>
                                <td class="nk-tb-col">
                                    {{$progress->completed_lessons}}
                                </td>
                                <td class="nk-tb-col">
                                    {{$progress->progress}}%
                                </td>
                            </tr><!-- .nk-tb-item -->
                        @endforeach
                        @if( ! $modulesProgress->count())
                            <tr>
                                <td colspan="5" class="text-center p-2">There are no entries yet.</td>
                            </tr>
                        @endif
                        </tbody>
                    </table><!-- .nk-tb-list -->
                </div>
            </div>
        </div><!-- .card -->
    </div>
</div>