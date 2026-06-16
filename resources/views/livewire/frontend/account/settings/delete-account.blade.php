<form action="#" wire:submit.prevent="deleteAccount" class="card card--base">
    <div class="card-header">
        <h6 class="card-header__heading">{{__('pages.settings.delete')}}</h6>
    </div>
    <div class="card-body">
        {{__('pages.settings.delete_description')}}
    </div>
    <div class="card-footer py-4 text-end">
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalConfirmDeleteAccount"
                class="btn btn-danger">{{ __('pages.settings.yes_delete_my_account') }}</button>
    </div>
</form>
