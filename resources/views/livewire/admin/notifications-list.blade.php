<div>
    <div class="card">
        <div class="card-body p-4">
            <h4 class="nk-modal-title">Header Top Bar</h4>
            <div class="form-group">
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" wire:model.live="headerTopBarToggle"
                           id="customSwitch1">
                    <label class="custom-control-label" for="customSwitch1">
                        {{ ! $headerTopBarToggle ? 'Disabled' : 'Enabled' }}
                    </label>
                </div>
            </div>
            <div class="form-group w-50">
                <input
                    class="form-control"
                    placeholder="Top Bar Description"
                    wire:model="headerTopBarDescription"
                />
            </div>
            <button class="btn btn-primary" wire:loading.attr="disabled" wire:click="updateTopBarConfiguration">
                <span wire:loading.remove wire:target="updateTopBarConfiguration">Update</span>
                <span wire:loading wire:target="updateTopBarConfiguration">
                    Updating...
                </span>
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h4 class="nk-modal-title">Send RealTime Notification</h4>
            <div class="nk-modal-text mt-n2">
                <div class="form-group">
                    <label class="form-label" for="type">Notification Type</label>
                    <select class="form-control" name="type" id="type" wire:model="type">
                        @foreach($types as $key => $type)
                            <option value="{{ $key }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="quill-minimal  bg-white mb-1" style="height: 300px;"
                         data-field="description"></div>
                    <textarea style="display: none" required wire:model="description" name="description"
                              id="description"></textarea>
                    @error('description')
                    <span class="invalid text-danger">{{$message}}</span>
                    @enderror
                </div>
            </div>
            <ul class="d-flex justify-content-center gx-4 mt-4">
                <li>
                    <button wire:loading.attr="disabled" data-bs-target="#sendNotification" class="btn btn-success"
                            wire:click.prevent="sendNotification">
                        <span wire:loading.remove>Send</span>
                        <span wire:loading>
                            Sending...
                        </span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

</div>

@push('scripts')
    @include('admin.partials.quill-editor')
@endpush

@script
<script>
    $wire.on('reset', () => {
        setTimeout(() => {
            initQuill();
        }, 0);
    });
</script>
@endscript
