<form action="#" class="card" wire:submit.prevent="createComment" style="margin-top: 20px;">
    <div class="card-body">
        <div class="d-flex flex-column gap-4">
            <div class="row gy-4">
                <div class="col-lg-12">
                    <div>
                        <label class="form-label">{{__('pages.comments.your_comment')}}</label>
                        <textarea class="form-control" wire:model="comment" rows="10" required></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer py-3 d-flex justify-content-end">
        <button type="button" wire:click.prevent="cancel" class="btn btn-link">{{__('pages.comments.cancel')}}</button>
        <button type="submit" class="btn btn-accent">{{__('pages.comments.submit_comment')}}</button>
    </div>
</form>
