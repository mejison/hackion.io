<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Settings</h3>
            </div><!-- .nk-block-head-content -->
        </div><!-- .nk-block-between -->
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner">
                    @if($saved)
                        <div class="alert alert-success mb-0">System settings successfully saved</div>
                    @endif
                    <form action="#" wire:submit.prevent="saveSettings" class="pt-2">
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <textarea required wire:model="envContent" class="form-control" id="value"
                                          rows="30"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <button data-bs-dismiss="modal" type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- .card -->
    </div><!-- .nk-block -->
</div>
@script
<script>
    $wire.on('setting-created', () => {
        $('#modalCreate').modal('hide');
    });
    $wire.on('setting-updated', () => {
        $('#modalEdit').modal('hide');
    });
</script>
@endscript
