<div>
    <div class="card card--base">
        <div class="card-body">
            <div class="hgroup">
                <span class="hgroup__eyebrow">{{__($frequency)}}</span>
                <h3 class="hgroup__heading">{{__(config('services.stripe.plan_name'))}}</h3>
            </div>
            @if($subscription->status !== 'active' && $subscription->status !== 'trialing')
                <p>{{__('Your subscription on :frequency Ultimate Plan has been expired. Renew to get all the Ultimate Plan perks.', [$frequency])}}</p>
                <div class="d-flex flex-column gap-2">
                    <div class="text-sm mb-1 text-white">{{__('pages.settings.expired')}}</div>
                    <div class="progress" role="progressbar" aria-label="" aria-valuenow="0" aria-valuemin="0"
                         aria-valuemax="100">
                        <div class="progress-bar bg-accent" style="width: 0%"></div>
                    </div>
                </div>
            @else
                <div class="d-flex flex-column gap-2">
                    <div class="text-sm mb-1 text-white">{{$daysLeft}} {{__('pages.days_remaining')}}</div>
                    <div class="progress" role="progressbar" aria-label="Number of stars" aria-valuenow="30"
                         aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-accent" style="width: {{100 * $daysLeft / $totalDays}}%"></div>
                    </div>
                </div>
            @endif
        </div>
        <div class="card-footer py-4 text-lg-end">
            {{--			<button type="button" class="btn btn-outline-secondary">Change Plan</button>--}}
            <button wire:confirm="{{__('pages.settings.do_you_really_want')}}"
                    wire:click="cancelSubscription" type="button"
                    class="btn btn-link text-danger">{{__('pages.settings.cancel_renewal')}}</button>
        </div>
    </div>
</div>
