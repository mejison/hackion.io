<div>
    <div class="mb-4">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner p-0">
                    <table class="nk-tb-list nk-tb-ulist">
                        <thead>
                        <tr class="nk-tb-item nk-tb-head">
                            <th class="nk-tb-col"><span class="sub-text">ID</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Laboratory</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Stack Name</span></th>
                            <th class="nk-tb-col"><span class="sub-text">IP Address</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Deadline</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Status</span></th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody>
                        @foreach($solvedLaboratoryInstances as $instance)
                            <tr class="nk-tb-item dragula-handle">
                                <td class="nk-tb-col">
                                    {{$instance->id}}
                                </td>
                                <td class="nk-tb-col">
                                    <a href="{{ route('admin.instance.show', $instance->id) }}" target="blank">
                                        {{$instance->laboratory?->title}}
                                    </a>
                                </td>
                                <td class="nk-tb-col">
                                    {{$instance->stack_name}}
                                </td>
                                <td class="nk-tb-col">
                                    {{$instance->ip_address}}
                                </td>
                                <td class="nk-tb-col">
                                    <span
                                        class="{{ $instance->deadline_at <= now() ? 'text-danger' : 'text-success' }}">{{$instance->deadline_at}}</span>
                                </td>
                                <td class="nk-tb-col">
                                    @if( ! $instance->deleted_at)
                                        <span class="badge badge-dim bg-success">Active</span>
                                    @else
                                        <span class="badge badge-dim bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr><!-- .nk-tb-item -->
                        @endforeach
                        @if( ! $solvedLaboratoryInstances->count())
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
