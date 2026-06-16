<form action="{{route('admin.course-features.update', $course)}}" method="post">
    @csrf
    @method('PUT')
    @forelse($course->features as $feature)
        <div class="row g-4 mb-3">
            <div class="col-lg-4">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control"
                               value="{{old('old_name.'.$feature->id, $feature->name)}}"
                               name="old_name[{{$feature->id}}]" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control"
                               value="{{old('old_description.'.$feature->id, $feature->description)}}"
                               name="old_description[{{$feature->id}}]" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label for="" class="form-label">&nbsp;</label>
                    <div class="form-control-wrap">
                        <button type="button"
                                onclick="removeRow($(this))" class="btn btn-lg btn-danger"><em
                                class="ni ni-trash"></em></button>
                        <button type="button" class="btn btn-lg btn-primary"
                                onclick="addRow($(this))"><em
                                class="ni ni-plus"></em></button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="row g-4 mb-3">
            <div class="col-lg-4">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control" value="" name="new_name[]" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control" value="" name="new_description[]" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label for="" class="form-label">&nbsp;</label>
                    <div class="form-control-wrap">
                        <button type="button"
                                onclick="removeRow($(this))" class="btn btn-lg btn-danger"><em
                                class="ni ni-trash"></em></button>
                        <button type="button" class="btn btn-lg btn-primary"
                                onclick="addRow($(this))"><em
                                class="ni ni-plus"></em></button>
                    </div>
                </div>
            </div>
        </div>
    @endforelse

    <div class="row save-button-row">
        <div class="col-12">
            <div class="form-group">
                <button type="submit" class="btn btn-lg btn-primary">Save</button>
            </div>
        </div>
    </div>
</form>
<div class="feature-template" style="display: none;">
    <div class="row g-4 mb-3">
        <div class="col-lg-4">
            <div class="form-group">
                <label class="form-label">Name</label>
                <div class="form-control-wrap">
                    <input type="text" class="form-control" value="" name="new_name[]" required>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-label">Description</label>
                <div class="form-control-wrap">
                    <input type="text" class="form-control" value="" name="new_description[]" required>
                </div>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <label for="" class="form-label">&nbsp;</label>
                <div class="form-control-wrap">
                    <button type="button"
                            onclick="removeRow($(this))" class="btn btn-lg btn-danger"><em class="ni ni-trash"></em>
                    </button>
                    <button type="button" class="btn btn-lg btn-primary"
                            onclick="addRow($(this))"><em
                            class="ni ni-plus"></em></button>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        const removeRow = (el) => {
            if (el.closest('form').find('.row').length == 2) {
                return false;
            }
            el.closest('.row').remove();
        }
        const addRow = (el) => {
            $('.save-button-row').before($('.feature-template').html())
        }
    </script>
@endpush
