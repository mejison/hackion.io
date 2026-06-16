<form action="{{route('admin.laboratory-questions.update', $laboratory)}}" method="post">
    @csrf
    @method('PUT')
    @forelse($laboratory->questions as $question)
        <div class="row g-4 mb-3">
            <div class="col-lg-4">
                <div class="form-group">
                    <label class="form-label">Question</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control"
                               value="{{old('old_question.'.$question->id, $question->question)}}"
                               name="old_question[{{$question->id}}]" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label class="form-label">Answers(e.g. 1,one)</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control"
                               value="{{old('old_answers.'.$question->id, implode(', ', $question->answers))}}"
                               name="old_answers[{{$question->id}}]" required>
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
                    <label class="form-label">Question</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control" value="" name="new_question[]" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label class="form-label">Answers(e.g. 1,one)</label>
                    <div class="form-control-wrap">
                        <input type="text" class="form-control" value="" name="new_answers[]" required>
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
<div class="question-template" style="display: none;">
    <div class="row g-4 mb-3">
        <div class="col-lg-4">
            <div class="form-group">
                <label class="form-label">Question</label>
                <div class="form-control-wrap">
                    <input type="text" class="form-control" value="" name="new_question[]" required>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-label">Answers(e.g. 1,one)</label>
                <div class="form-control-wrap">
                    <input type="text" class="form-control" value="" name="new_answers[]" required>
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
            $('.save-button-row').before($('.question-template').html())
        }
    </script>
@endpush
