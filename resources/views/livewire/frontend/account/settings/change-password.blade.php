<form action="#" wire:submit.prevent="changePassword" class="card card--base">
    <div class="card-header">
        <h6 class="card-header__heading">{{__('pages.settings.change_password')}}</h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-column gap-4">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div>
                        <label for="change-pass-current"
                               class="form-label">{{__('pages.settings.current_password')}}</label>
                        <input class="form-control" wire:model="currentPassword" type="password"
                               id="change-pass-current"/>
                        @error('currentPassword')
                        <span class="text-danger text-xs error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div>
                        <label for="change-pass-new" class="form-label">{{__('pages.settings.new_password')}}</label>
                        <input class="form-control" wire:model="newPassword" type="password" id="change-pass-new"/>
                        @error('newPassword')
                        <span class="text-danger text-xs error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div>
                        <label for="change-pass-confirm"
                               class="form-label">{{__('pages.settings.confirm_password')}}</label>
                        <input class="form-control" wire:model="passwordConfirmation" type="password"
                               id="change-pass-confirm"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer py-3 d-flex justify-content-between">
        <div class="w-75">
        </div>
        <div class="w-25 text-end" style="line-height: 56px">
            <button type="submit" class="btn btn-accent">{{__('pages.settings.save_changes')}}</button>
        </div>
    </div>
</form>
