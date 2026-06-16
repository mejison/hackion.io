<form action="#" class="card card--base" wire:submit.prevent="createComment">
    <div class="card-header">
        <h6 class="card-header__heading">{{__('pages.comments.leave_your_comment')}}</h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-column gap-4">
            <div class="row gy-4">
                <div class="col-lg-12">
                    <div>
                        <label for="comment-textarea" class="form-label">{{__('pages.comments.your_comment')}}</label>
                        <textarea class="form-control" wire:model="comment" id="comment-textarea" rows="10"
                                  required></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer py-3 d-flex justify-content-between">
        <div class="w-75">
            @if($successMessage)
                <div class="alert alert-success mb-0">{{__('pages.comments.comment_successfully_created')}}</div>
            @endif
        </div>
        <div class="w-25 text-end" style="line-height: 56px">
            <button type="submit" class="btn btn-accent">{{__('pages.comments.submit_comment')}}</button>
        </div>
    </div>
</form>

@if($successMessage)
    @script
    <script>
        Livewire.dispatch('alert', [{
            'title': "{{__('pages.comments.comment_successfully_created')}}"
        }
        ])
    </script>
    @endscript
@endif
