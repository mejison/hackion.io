<div classs="mr-3">
    <div class="alert alert-info mb-0 d-flex justify-items-center align-items-center">
        <div class="w-100 pr-5">
            {{ __('pages.email_verification.verify_your_email_address') }}
            <p class="m-0">{{ __('pages.email_verification.we_have_sent_a_verification_link_to') }}
                <strong>{{ auth()->user()->email }}</strong></p>
        </div>
        <div class="ml-auto w-25 text-end">
            <a class="btn btn-accent"
               wire:click.prevent="resendEmail">{{ __('pages.email_verification.resend_email') }}</a>
        </div>
    </div>
</div>

@script
<script>
    window.onload = () => {
        const query = new URLSearchParams(window.location.search);
        if (query.get('requires_subscription')) {
            window.history.replaceState({}, '', location.pathname);
            $wire.dispatch('alert', [{
                'type': 'danger',
                'title': 'Oops',
                'message': "{{ __('messages.you_need_active_subscription_to_access_to_the_content') }}"
            }])
        }
    }
</script>
@endscript
