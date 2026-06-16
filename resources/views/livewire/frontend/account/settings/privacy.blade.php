<form action="#" wire:submit.prevent="save" class="card card--base">
    <div class="card-header">
        <h6 class="card-header__heading">{{__('pages.settings.privacy')}}</h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-column gap-4">
            <div class="form-check form-check-reverse form-switch">
                <input wire:model="isPrivate" {{$isPrivate?'checked':''}} class="form-check-input" type="checkbox"
                       role="switch"
                       id="privacy-acc-private">
                <label class="form-check-label text-start d-block" for="privacy-acc-private">
                    {{__('pages.settings.make_account_private')}}
                    <span
                        class="form-check-label__desc">{{__('pages.settings.make_account_private_description')}}</span>
                </label>
            </div>
            <div class="form-check form-check-reverse form-switch">
                <input wire:model="allowEmailNotifications" class="form-check-input" type="checkbox" role="switch"
                       id="privacy-email-notifications" {{$allowEmailNotifications?'checked':''}}>
                <label class="form-check-label text-start d-block"
                       for="privacy-email-notifications">
                    {{__('pages.settings.allow_email_notifications')}}
                    <span
                        class="form-check-label__desc">{{__('pages.settings.allow_email_notifications_description')}}</span>
                </label>
            </div>
            {{--<div class="form-check form-check-reverse form-switch">
                <input wire:model="allowMentions" class="form-check-input" type="checkbox" role="switch"
                       id="privacy-mentions" {{$allowMentions?'checked':''}}>
                <label class="form-check-label text-start d-block" for="privacy-mentions">
                    {{__('pages.settings.allow_mentions')}}
                    <span
                        class="form-check-label__desc">{{__('pages.settings.allow_mentions_description')}}</span>
                </label>
            </div>--}}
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
